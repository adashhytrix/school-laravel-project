<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('subject');
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->date('exam_date');
            $table->time('start_time')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->decimal('total_marks', 8, 2);
            $table->decimal('pass_marks', 8, 2);
            $table->enum('type', ['midterm', 'final', 'quiz', 'assignment'])->default('midterm');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
