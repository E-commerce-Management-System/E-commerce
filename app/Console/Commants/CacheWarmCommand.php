<?php

namespace App\Console\Commands;

use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\Console\Command;

class CacheWarmCommand extends Command
{
    protected $signature = 'cache:warm';
    protected $description = 'Pre-warm hot caches (active categories, default product listing) after deploy or cache:clear';

    public function handle(CategoryService $categoryService, ProductService $productService): int
    {
        $this->components->info('Warming caches...');

        $start = microtime(true);
        $categories = $categoryService->activeList();
        $this->components->twoColumnDetail('categories:active_list', count($categories).' items ('.$this->ms($start).'ms)');

        $start = microtime(true);
        $products = $productService->search([], 15);
        $this->components->twoColumnDetail('products:default_listing:page_1', $products->total().' items ('.$this->ms($start).'ms)');

        $this->components->info('Cache warm-up complete.');
        return self::SUCCESS;
    }

    protected function ms(float $start): string
    {
        return number_format((microtime(true) - $start) * 1000, 1);
    }
}