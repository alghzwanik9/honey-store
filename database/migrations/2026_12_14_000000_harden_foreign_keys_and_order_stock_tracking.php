<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'stock_restored')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->boolean('stock_restored')->default(false)->after('status');
            });
        }

        // Clean any orphaned user references before adding the foreign key constraint.
        DB::table('orders')
            ->whereNotNull('user_id')
            ->whereNotIn('user_id', DB::table('users')->select('id'))
            ->update(['user_id' => null]);

        if (! $this->hasForeignKeyOnColumn('orders', 'user_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();
            });
        }

        Schema::table('products', function (Blueprint $table) {
            if ($this->hasForeignKeyOnColumn('products', 'category_id')) {
                $table->dropForeign(['category_id']);
            }
            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->restrictOnDelete();
        });

        Schema::table('order_items', function (Blueprint $table) {
            if ($this->hasForeignKeyOnColumn('order_items', 'product_id')) {
                $table->dropForeign(['product_id']);
            }
            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if ($this->hasForeignKeyOnColumn('order_items', 'product_id')) {
                $table->dropForeign(['product_id']);
            }
            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->cascadeOnDelete();
        });

        Schema::table('products', function (Blueprint $table) {
            if ($this->hasForeignKeyOnColumn('products', 'category_id')) {
                $table->dropForeign(['category_id']);
            }
            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->cascadeOnDelete();
        });

        if ($this->hasForeignKeyOnColumn('orders', 'user_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        }

        if (Schema::hasColumn('orders', 'stock_restored')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('stock_restored');
            });
        }
    }

    private function hasForeignKeyOnColumn(string $table, string $column): bool
    {
        foreach (Schema::getForeignKeys($table) as $fk) {
            if (($fk['columns'] ?? []) === [$column]) {
                return true;
            }
        }

        return false;
    }
};
