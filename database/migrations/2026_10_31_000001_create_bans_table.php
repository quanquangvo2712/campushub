<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Migration tạo bảng ban trực thuộc câu lạc bộ (BAN). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_id')
                  ->constrained('clubs')
                  ->onDelete('cascade');         // Xoá CLB → xoá ban
            $table->string('name', 100);          // Tên ban (VD: Ban Kỹ thuật, Ban Truyền thông)
            $table->text('description')->nullable(); // Mô tả nhiệm vụ của ban
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bans');
    }
};

