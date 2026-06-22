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

        Schema::create('informasis', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->string('nik', 16);

            $table->string('email');

            $table->string('phone');

            $table->string('institution');

            $table->text('address');

            $table->string('ktp_path');

            $table->string('permohonan_path');

            $table->string('rincian');

            $table->string('tujuan');

            $table->timestamps();

        });

    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informasis');
    }
};
