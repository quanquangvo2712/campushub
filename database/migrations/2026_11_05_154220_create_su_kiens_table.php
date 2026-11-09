<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('su_kiens', function (Blueprint $table) {
            $table->increments('id'); 

            $table->string('TenSuKien', 255);
            $table->text('MoTa')->nullable();
            $table->string('DiaDiem', 255)->nullable();
            $table->dateTime('ThoiGianBatDau');
            $table->dateTime('ThoiGianKetThuc');
            $table->dateTime('HanDangKy')->nullable();
            $table->integer('SoLuongToiDa')->default(0);

            $table->string('LoaiSuKien', 30); 
            $table->string('PhanLoaiNoiBo', 30)->nullable();

            $table->unsignedInteger('MaBan')->nullable();

            $table->string('MaQRToken', 255)->nullable();
            $table->boolean('TrangThaiCheckIn')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('su_kiens');
    }
};
