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
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type'); // Menampung 'download' atau 'link'
            $table->string('category'); // Menampung kategori seperti 'Profile Balai'
            $table->string('file_path')->nullable(); // Nullable jika datanya berupa link
            $table->string('related_link')->nullable(); // Nullable jika datanya berupa file upload
            $table->string('author')->nullable();
            $table->integer('download_count')->default(0); // Nilai awal 0
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};