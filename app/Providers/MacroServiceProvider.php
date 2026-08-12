<?php

namespace App\Providers;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\ServiceProvider;

class MacroServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        /**
         * Standard columns សម្រាប់ Migration ទាំងអស់
         * ប្រើ: $table->standardColumns();
         * → timestamps() + softDeletes()
         */
        Blueprint::macro('standardColumns', function () {
            /** @var Blueprint $this */
            $this->timestamps();
            $this->softDeletes();
        });

        /**
         * Foreign Key convention ស្តង់ដារ
         * ប្រើ: $table->belongsToModel('category');
         * → category_id, foreign key → categories.id, cascade on delete
         */
        Blueprint::macro('belongsToModel', function (string $model, bool $nullable = false, string $onDelete = 'cascade') {
            /** @var Blueprint $this */
            $column = $this->foreignId("{$model}_id");

            if ($nullable) {
                $column->nullable();
            }

            $column->constrained()->onDelete($onDelete);

            return $column;
        });
    }
}