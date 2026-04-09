<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('news', function (Blueprint $table) {
            $table->string('video_youtube')->nullable()->after('image');
            $table->string('video_file')->nullable()->after('video_youtube');
            $table->date('published_at')->nullable()->after('video_file');
        });
    }
    public function down(): void {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['video_youtube', 'video_file', 'published_at']);
        });
    }
};
