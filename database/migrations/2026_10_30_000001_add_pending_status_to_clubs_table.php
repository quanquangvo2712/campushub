<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Thêm trạng thái 'pending' và cột approved_at vào bảng clubs. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            // Đổi enum để bổ sung trạng thái chờ duyệt
            $table->enum('status', ['active', 'inactive', 'pending'])
                  ->default('pending')
                  ->change();

            // Thời điểm Admin duyệt CLB; null = chưa được duyệt
            $table->timestamp('approved_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            $table->dropColumn('approved_at');

            $table->enum('status', ['active', 'inactive'])
                  ->default('active')
                  ->change();
        });
    }
};
