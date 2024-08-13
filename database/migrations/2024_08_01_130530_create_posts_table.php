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
            $table->foreignId('author_id');
            $table->string('post_type', 10)->index(); /* -- type: post,page -- */
            $table->string('title')->index();
            $table->string('meta_title');
            $table->string('slug')->unique();
            $table->string('thumbnail', 255)->nullable();
            $table->string('summary');
            $table->text('body');
            $table->boolean('is_active')->nullable()->default(false);
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users');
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
