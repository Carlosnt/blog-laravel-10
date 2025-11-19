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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('subcategory_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->string('title');
            $table->string('image')->nullable();
            $table->string('image_description')->nullable();
            $table->string('url')->nullable();
            $table->string('author')->nullable();
            $table->string('instagram_author')->nullable();
            $table->string('about_author')->nullable();
            $table->bigInteger('views')->default(0);
            $table->longText('description');
            $table->boolean('status')->default(true);

            $table->foreign('category_id')->references('id')->on('categories');
            $table->foreign('subcategory_id')->references('id')->on('subcategories');
            $table->foreign('user_id')->references('id')->on('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
