<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('cover_image')->nullable();
            $table->decimal('price', 10, 2);
            $table->date('published_date');
            $table->tinyInteger('_deleted')->default(0)->comment('0=active, 1=soft-deleted');
            $table->timestamps();

            // Indexes for performance
            $table->index('_deleted');
            $table->index(['title', '_deleted']);
            $table->index(['author', '_deleted']);
            $table->index('published_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
