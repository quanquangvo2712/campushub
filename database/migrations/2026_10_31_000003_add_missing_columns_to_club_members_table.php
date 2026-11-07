<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Thêm các cột còn thiếu theo đặc tả vào bảng club_members (NgayThamGia, TrangThai). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('club_members', function (Blueprint $table) {
            $table->timestamp('joined_at')
                  ->nullable()
                  ->after('academic_year');  // Ngày chính thức tham gia CLB

            $table->enum('status', ['active', 'inactive', 'pending'])
                  ->default('active')
                  ->after('joined_at');      // Trạng thái membership
        });
    }

    public function down(): void
    {
        Schema::table('club_members', function (Blueprint $table) {
            $table->dropColumn(['joined_at', 'status']);
        });
    }
};

