<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description');
            $table->longText('full_description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('category'); // laravel, php, react, vue, ecommerce, hotel, erp, cybersecurity, others
            $table->json('technologies')->nullable(); // ["Laravel", "MySQL", "Vue.js"]
            $table->json('features')->nullable(); // ["Feature 1", "Feature 2"]
            $table->text('challenges')->nullable();
            $table->text('solutions')->nullable();
            $table->string('live_demo_url')->nullable();
            $table->string('github_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('view_count')->default(0);
            $table->integer('sort_order')->default(0);
            $table->string('client_name')->nullable();
            $table->date('completion_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
