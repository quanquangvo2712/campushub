<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Thêm các cột còn thiếu theo đặc tả vào bảng clubs (SDT, URLAnhNen). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            $table->string('phone', 20)
                  ->nullable()
                  ->after('email');           // Số điện thoại liên hệ CLB

            $table->string('cover_image', 2048)
                  ->nullable()
                  ->after('logo');            // Ảnh nền / ảnh bìa CLB
        });
    }

    public function down(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            $table->dropColumn(['phone', 'cover_image']);
        });
    }
};

