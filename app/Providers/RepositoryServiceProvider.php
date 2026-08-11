<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bindings នឹងបន្ថែមនៅ Phase B3 (Category) ជា example ដំបូង
        // $this->app->bind(
        //     \App\Repositories\Contracts\CategoryRepositoryInterface::class,
        //     \App\Repositories\CategoryRepository::class
        // );
    }
}