<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {

            $table->id();

            $table->string('site_name')
                ->default('Cold Tech');

            $table->string('logo')
                ->nullable();

            $table->string('hero_title')
                ->nullable();

            $table->text('hero_subtitle')
                ->nullable();

            $table->string('hero_image')
                ->nullable();

            $table->text('footer_text')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};