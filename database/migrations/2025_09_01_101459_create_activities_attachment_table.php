<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('activities_attachment', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('activityID');
            $table->string('attachment_file')->nullable();
            $table->timestamps();

            $table->foreign('activityID')->references('id')->on('activities')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('activities_attachment');
    }
};
