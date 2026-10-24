<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tạo bảng câu lạc bộ.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clubs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_category_id')
                  ->constrained('club_categories')
                  ->onDelete('restrict');         // Khoá ngoại tới danh mục
            $table->string('name', 200);           // Tên CLB
            $table->string('slug', 220)->unique(); // Slug dùng cho URL chi tiết
            $table->string('short_description', 300)->nullable(); // Mô tả ngắn (hiển thị trên card)
            $table->text('description')->nullable();              // Mô tả đầy đủ (trang chi tiết)
            $table->string('logo', 500)->nullable();              // Đường dẫn logo
            $table->string('email', 150)->nullable();             // Email liên hệ
            $table->string('facebook_url', 500)->nullable();      // Link fanpage
            $table->string('founded_year', 10)->nullable();       // Năm thành lập
            $table->enum('status', ['active', 'inactive'])->default('active'); // Trạng thái
            $table->unsignedInteger('member_count')->default(0);  // Số lượng thành viên (cache)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clubs');
    }
};
