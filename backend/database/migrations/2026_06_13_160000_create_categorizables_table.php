<?php

use App\Models\Category;
use App\Models\PackagingMaterial;
use App\Models\Product;
use App\Models\RawMaterial;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorizables', function (Blueprint $table) {
            $table->foreignUuid('category_id')->constrained()->cascadeOnDelete();
            $table->uuidMorphs('categorizable');
            $table->unique(['category_id', 'categorizable_id', 'categorizable_type'], 'categorizable_unique');
        });

        // Migrate existing category_id data to pivot
        $catBySlug = Category::pluck('id', 'slug');

        // Products: category string → slug lookup
        Product::chunk(100, function ($products) use ($catBySlug) {
            foreach ($products as $p) {
                if ($p->category && isset($catBySlug[$p->category])) {
                    $p->categories()->attach($catBySlug[$p->category]);
                }
            }
        });

        // Raw materials: category_id FK
        RawMaterial::whereNotNull('category_id')->chunk(100, function ($materials) {
            foreach ($materials as $m) {
                $m->categories()->attach($m->category_id);
            }
        });

        // Packaging materials: category_id FK
        PackagingMaterial::whereNotNull('category_id')->chunk(100, function ($materials) {
            foreach ($materials as $m) {
                $m->categories()->attach($m->category_id);
            }
        });

        // Drop old FK columns
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
        Schema::table('raw_materials', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
        Schema::table('packaging_materials', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->nullOnDelete()->after('category');
        });
        Schema::table('raw_materials', function (Blueprint $table) {
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->nullOnDelete()->after('name');
        });
        Schema::table('packaging_materials', function (Blueprint $table) {
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->nullOnDelete()->after('name');
        });

        Schema::dropIfExists('categorizables');
    }
};
