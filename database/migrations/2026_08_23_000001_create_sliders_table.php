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
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('badge')->nullable(); // e.g. "MEGA CLEARANCE", "TRENDING STYLES"
            $table->string('title'); // e.g. "The Art Of Modern Luxury"
            $table->string('subtitle')->nullable(); // e.g. "50-80% OFF On Premium Collections"
            $table->text('description')->nullable(); // Promotional text
            $table->string('image'); // Desktop banner image
            $table->string('mobile_image')->nullable(); // Optional dedicated mobile banner
            $table->string('btn_text')->nullable()->default('Shop Now');
            $table->string('btn_link')->nullable()->default('/shop');
            $table->string('btn_text_2')->nullable();
            $table->string('btn_link_2')->nullable();
            $table->string('text_color')->default('dark'); // 'dark' or 'light'
            $table->string('text_position')->default('left'); // 'left', 'center', 'right'
            $table->integer('serial_number')->default(0); // Display sort order
            $table->boolean('status')->default(true); // Active / Inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};
