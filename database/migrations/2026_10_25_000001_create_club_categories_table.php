<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tạo bảng danh mục (thể loại) câu lạc bộ.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('club_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);           // Tên thể loại (VD: Học thuật, Thể thao, Văn nghệ...)
            $table->string('slug', 120)->unique();  // Slug dùng để lọc trên URL
            $table->string('icon', 50)->nullable(); // Bootstrap icon class (VD: bi-book)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('club_categories');
    }
};
