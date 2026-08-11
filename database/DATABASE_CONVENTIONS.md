# Database Naming Conventions

## Tables
- ឈ្មោះ Table ជា **plural snake_case**: `products`, `order_items`, `shipping_addresses`

## Primary Key
- `id` (unsignedBigInteger, auto increment) — Laravel default

## Foreign Keys
- ទម្រង់: `{model}_id` → ឧ. `category_id`, `product_id`
- ប្រើ macro `$table->belongsToModel('category')`
- Default `onDelete('cascade')` លុះត្រាតែចែងផ្សេង (nullable + `set null`)

## Unique Fields
- `sku`, `email`, `slug` → `->unique()`

## Indexes
- Fields ដែលប្រើ Search/Filter ញឹកញាប់ (`status`, `featured`, `category_id`) → `->index()`

## Soft Deletes
- Table ណាដែលមិនត្រូវលុបជាអចិន្ត្រៃយ៍ (products, categories, orders...) → `$table->softDeletes()`
- Table pivot/log (activity_logs, cart_items) → **មិនប្រើ** soft delete

## Timestamps
- គ្រប់ Table ទាំងអស់ត្រូវមាន `created_at`, `updated_at`
- ប្រើ macro រួម: `$table->standardColumns();` (timestamps + softDeletes)

## Example Migration Pattern

    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique();
        $table->string('image')->nullable();
        $table->standardColumns();
    });

    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->belongsToModel('category');
        $table->belongsToModel('brand', nullable: true);
        $table->string('sku')->unique();
        $table->string('name');
        $table->string('slug')->unique();
        $table->index(['status', 'featured']);
        $table->standardColumns();
    });