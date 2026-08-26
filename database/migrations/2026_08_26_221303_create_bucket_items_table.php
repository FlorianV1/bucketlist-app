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
        Schema::create('bucket_items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->default('travel');
            $table->string('status')->default('dreaming');
            $table->string('visibility')->default('private');
            $table->string('cover_image')->nullable();
            $table->string('location')->nullable();
            $table->date('target_date')->nullable();
            $table->decimal('budget_target', 10, 2)->nullable();
            $table->decimal('budget_saved', 10, 2)->default(0);
            $table->text('note_to_self')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bucket_items');
    }
};
