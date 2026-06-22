<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {

            $table->id();

            $table->string('code')->unique();

            $table->enum(
                'type',
                [
                    'fixed',
                    'percentage'
                ]
            );

            $table->decimal(
                'value',
                10,
                2
            );

            $table->decimal(
                'minimum_amount',
                10,
                2
            )->default(0);

            $table->date(
                'expiry_date'
            )->nullable();

            $table->boolean(
                'status'
            )->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'coupons'
        );
    }
};