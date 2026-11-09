<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('su_kiens', function (Blueprint $table) {
            $table->renameColumn('id', 'MaSuKien');
        });

        Schema::table('su_kiens', function (Blueprint $table) {
            $table->string('URLAnhNen', 2048)->nullable();
            $table->dateTime('ThoiGianMoDangKy')->nullable();
            $table->dateTime('ThoiGianDongDangKy')->nullable();
            $table->string('TrangThai', 100)->default('CHUA_MO_DANG_KY');
            $table->unsignedInteger('MaCLB')->nullable();
            $table->unsignedInteger('MaDanhMucSuKien')->nullable();
        });

        DB::table('su_kiens')->update([
            'ThoiGianDongDangKy' => DB::raw('HanDangKy'),
        ]);

        Schema::table('su_kiens', function (Blueprint $table) {
            $table->dropColumn([
                'HanDangKy',
                'LoaiSuKien',
                'PhanLoaiNoiBo',
                'MaBan',
                'MaQRToken',
                'TrangThaiCheckIn',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('su_kiens', function (Blueprint $table) {
            $table->dateTime('HanDangKy')->nullable();
            $table->string('LoaiSuKien', 30)->default('NOI_BO');
            $table->string('PhanLoaiNoiBo', 30)->nullable();
            $table->unsignedInteger('MaBan')->nullable();
            $table->string('MaQRToken', 255)->nullable();
            $table->boolean('TrangThaiCheckIn')->default(false);
        });

        DB::table('su_kiens')->update([
            'HanDangKy' => DB::raw('ThoiGianDongDangKy'),
        ]);

        Schema::table('su_kiens', function (Blueprint $table) {
            $table->dropColumn([
                'URLAnhNen',
                'ThoiGianMoDangKy',
                'ThoiGianDongDangKy',
                'TrangThai',
                'MaCLB',
                'MaDanhMucSuKien',
            ]);
            $table->renameColumn('MaSuKien', 'id');
        });
    }
};
