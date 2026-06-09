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
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->string('advert_uuid')->nullable()->unique();
            $table->string('title');
            $table->integer('price')->nullable();
            $table->integer('mileage')->nullable()->after('price');
            $table->string('region')->nullable();
            $table->string('city')->nullable();
            $table->longText('description')->nullable();
            $table->json('images')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->text('url');
            
            // дата объявления
            $table->timestamp('parsed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
