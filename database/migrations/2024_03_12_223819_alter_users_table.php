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
        Schema::table('users', function (Blueprint $table) {
            $table->string('image')->after('name')->nullable();
            $table->string('instagram')->after('image')->nullable();
            $table->string('facebook')->after('instagram')->nullable();
            $table->string('youtube')->after('facebook')->nullable();
            $table->text('about_me')->after('youtube')->nullable();
            $table->boolean('is_admin')->after('about_me')->default(false);
            $table->char('status',1)->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('image');
            $table->string('instagram');
            $table->string('facebook');
            $table->string('youtube');
            $table->text('about_me');
            $table->boolean('is_admin');
        });
    }
};
