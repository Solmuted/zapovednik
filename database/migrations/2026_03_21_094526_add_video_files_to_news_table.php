<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::table('news', function (Blueprint $table) {
        $table->json('video_files')->nullable()->after('video_file');
    });
    }
    public function down(): void {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn('video_files');
        });
    }
};
