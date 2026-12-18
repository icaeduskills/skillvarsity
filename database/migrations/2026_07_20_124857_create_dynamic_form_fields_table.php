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
        Schema::create('dynamic_form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dynamic_form_id')->constrained('dynamic_forms')->onDelete('cascade');
            $table->string('name');
            $table->string('type')->default('text');
            $table->string('label')->nullable();
            $table->string('placeholder')->nullable();
            $table->text('default_value')->nullable();
            $table->json('options_json')->nullable();
            $table->boolean('is_required')->default(0);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dynamic_form_fields');
    }
};
