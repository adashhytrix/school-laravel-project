<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_papers', function (Blueprint $table) {
            $table->unsignedSmallInteger('duration_minutes')->default(60);
        });

        DB::table('exam_papers')->orderBy('id')->each(function ($paper) {
            $duration = DB::table('exams')
                ->where('id', $paper->exam_id)
                ->value('duration_minutes');

            if ($duration !== null) {
                DB::table('exam_papers')
                    ->where('id', $paper->id)
                    ->update(['duration_minutes' => $duration]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('exam_papers', function (Blueprint $table) {
            $table->dropColumn('duration_minutes');
        });
    }
};
