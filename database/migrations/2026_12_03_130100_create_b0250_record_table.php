<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0250_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_code');
            $table->string('site_name');
            $table->unsignedInteger('percent_done')->default(0);
            $table->dateTime('window_start')->nullable();
            $table->string('external_ref');
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0250_record');
    }
};
