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
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('editor_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->foreignId('category_id')
                ->constrained('template_categories')
                ->onDelete('cascade');

            $table->string('title');

            $table->string('slug')->unique();

            $table->text('description');

            $table->string('thumbnail');
           
            
            $table->string('demo_url')->nullable();

            $table->enum('type', [
                'free',
                'premium'
            ])->default('free');


            $table->integer('total_usage')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
