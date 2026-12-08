<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE orders MODIFY COLUMN user_id BIGINT UNSIGNED NULL');
            DB::statement("ALTER TABLE orders MODIFY COLUMN status VARCHAR(32) NOT NULL DEFAULT 'pending'");
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->change();
                $table->string('status', 32)->default('pending')->change();
            });
        }

        if (! Schema::hasIndex('orders', 'orders_user_id_index')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->index('user_id', 'orders_user_id_index');
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE orders MODIFY COLUMN user_id DECIMAL(10, 2) NULL');
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'shipped', 'completed') NOT NULL DEFAULT 'pending'");
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->decimal('user_id', 10, 2)->nullable()->change();
                $table->enum('status', ['pending', 'shipped', 'completed'])->default('pending')->change();
            });
        }
    }
};
