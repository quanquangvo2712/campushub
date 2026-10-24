<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tạo bảng thành viên ban chủ nhiệm / thành viên CLB.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('club_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_id')
                  ->constrained('clubs')
                  ->onDelete('cascade');           // Xóa CLB → xóa thành viên
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');           // User có thể bị xoá
            $table->string('full_name', 150);      // Tên hiển thị (không bắt buộc phải là tài khoản)
            $table->string('position', 100);       // Chức vụ (VD: Chủ nhiệm, Phó chủ nhiệm...)
            $table->string('avatar', 500)->nullable(); // Ảnh đại diện thành viên
            $table->string('email', 150)->nullable();
            $table->tinyInteger('sort_order')->default(0); // Thứ tự hiển thị
            $table->boolean('is_board')->default(false);   // Có phải ban chủ nhiệm không
            $table->string('academic_year', 20)->nullable(); // Năm học đảm nhận
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('club_members');
    }
};
