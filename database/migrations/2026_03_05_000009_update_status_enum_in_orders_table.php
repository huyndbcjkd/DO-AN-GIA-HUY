<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Đổi ENUM sang giá trị mới
            $table->enum('status', [
                'pending', 'confirmed', 'shipping', 'completed', 'failed', 'refunded'
            ])->default('pending')->change();
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', [
                'pending', 'processing', 'shipped', 'delivered', 'cancelled'
            ])->default('pending')->change();
        });
    }
};
