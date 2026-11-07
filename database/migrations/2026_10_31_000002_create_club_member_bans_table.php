<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Migration tạo bảng liên kết thành viên CLB với ban (THANHVIEN_BAN). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('club_member_bans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_member_id')
                  ->constrained('club_members')
                  ->onDelete('cascade');         // Xoá thành viên → xoá phân ban
            $table->foreignId('ban_id')
                  ->constrained('bans')
                  ->onDelete('cascade');         // Xoá ban → xoá phân ban
            $table->timestamps();
            $table->unique(['club_member_id', 'ban_id']); // Ràng buộc duy nhất
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('club_member_bans');
    }
};
