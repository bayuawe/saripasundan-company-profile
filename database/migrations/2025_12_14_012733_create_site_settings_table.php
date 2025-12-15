<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique()->index();
            $table->string('label')->nullable();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, textarea, image, toggle, color, json
            $table->string('group')->default('general'); // general, hero, about, contact, etc
            $table->boolean('is_locked')->default(false); // prevent deletion
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
