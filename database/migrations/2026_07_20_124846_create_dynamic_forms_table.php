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
        Schema::create('dynamic_forms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('post_method')->default('POST');
            $table->string('action_route')->nullable();
            $table->string('custom_label')->nullable();
            $table->text('multi_line_quote')->nullable();
            $table->string('button_type')->default('submit');
            $table->string('button_label')->default('Submit');
            $table->json('email_options')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dynamic_forms');
    }
};
