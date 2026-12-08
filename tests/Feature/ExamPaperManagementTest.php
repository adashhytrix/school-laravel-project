<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamPaper;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamPaperManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_edit_print_and_delete_a_question_paper(): void
    {
        $this->actingAs(User::factory()->create());
        $exam = $this->createExam();
        $paperData = [
            'exam_id' => $exam->id,
            'duration_minutes' => 75,
            'title' => 'Algebra final paper',
            'instructions' => 'Answer all questions.',
            'questions' => [
                [
                    'text' => 'Which value solves 2x = 10?',
                    'marks' => 4,
                    'type' => 'multiple_choice',
                    'options' => ['2', '4', '5', '10'],
                    'correct_options' => [2],
                ],
                ['text' => 'Factor x² - 9.', 'marks' => 6, 'type' => 'written'],
            ],
        ];

        $this->get(route('papers.create', ['exam_id' => $exam->id]))
            ->assertOk()
            ->assertSee('scheduled exam total');

        $this->post(route('papers.store'), $paperData)
            ->assertRedirect(route('papers.index'));

        $paper = ExamPaper::firstOrFail();
        $this->assertSame('Algebra final paper', $paper->title);
        $this->assertSame(75, $paper->duration_minutes);
        $this->assertSame(10.0, $paper->question_total);
        $this->assertSame([2], $paper->questions[0]['correct_options']);

        $this->get(route('papers.index'))->assertOk()->assertSee('Algebra final paper');
        $this->get(route('papers.show', $paper))
            ->assertOk()
            ->assertSee('Which value solves 2x = 10?')
            ->assertSeeInOrder([
                '<span class="shrink-0 font-semibold">A.</span>',
                '<span aria-hidden="true" class="inline-block h-4 w-4 shrink-0 border border-ink-500"></span>',
                '2',
            ], false)
            ->assertDontSee('Correct');
        $this->get(route('papers.edit', $paper))
            ->assertOk()
            ->assertSee('Algebra final paper')
            ->assertSee('Correct');

        $this->get(route('papers.print', $paper))
            ->assertOk()
            ->assertSee('<div class="school">SchoolHub</div>', false)
            ->assertSee('<strong>Duration:</strong> 75 minutes', false)
            ->assertSee('Which value solves 2x = 10?')
            ->assertSeeInOrder([
                '<strong>A.</strong>',
                '<span class="option-checkbox" aria-hidden="true"></span>',
                '2',
            ], false)
            ->assertSee('D.</strong>', false)
            ->assertSee('10')
            ->assertDontSee('Correct')
            ->assertSee('window.print()')
            ->assertSee('Total marks:');

        $this->put(route('papers.update', $paper), [
            ...$paperData,
            'title' => 'Updated algebra paper',
            'duration_minutes' => 45,
            'questions' => [['text' => 'Find x when x + 3 = 8.', 'marks' => 10, 'type' => 'written']],
        ])->assertRedirect(route('papers.show', $paper));

        $this->assertDatabaseHas('exam_papers', [
            'id' => $paper->id,
            'title' => 'Updated algebra paper',
            'duration_minutes' => 45,
        ]);

        $this->delete(route('papers.destroy', $paper))
            ->assertRedirect(route('papers.index'));

        $this->assertDatabaseMissing('exam_papers', ['id' => $paper->id]);
    }

    public function test_question_paper_requires_at_least_one_valid_question(): void
    {
        $this->actingAs(User::factory()->create());
        $exam = $this->createExam();

        $this->from(route('papers.create'))
            ->post(route('papers.store'), [
                'exam_id' => $exam->id,
                'title' => 'Empty paper',
                'questions' => [],
            ])
            ->assertSessionHasErrors('questions');

        $this->assertDatabaseCount('exam_papers', 0);
    }

    public function test_question_marks_must_match_the_scheduled_exam_total(): void
    {
        $this->actingAs(User::factory()->create());
        $exam = $this->createExam();

        $this->from(route('papers.create'))
            ->post(route('papers.store'), [
                'exam_id' => $exam->id,
                'duration_minutes' => 90,
                'title' => 'Incorrect total',
                'questions' => [['text' => 'A question worth less than the exam.', 'marks' => 9, 'type' => 'written']],
            ])
            ->assertSessionHasErrors('questions');

        $this->assertDatabaseCount('exam_papers', 0);
    }

    public function test_multiple_choice_questions_require_four_non_empty_options(): void
    {
        $this->actingAs(User::factory()->create());
        $exam = $this->createExam();

        $this->from(route('papers.create'))
            ->post(route('papers.store'), [
                'exam_id' => $exam->id,
                'duration_minutes' => 90,
                'title' => 'Incomplete choices',
                'questions' => [[
                    'text' => 'Choose an answer.',
                    'marks' => 10,
                    'type' => 'multiple_choice',
                    'options' => ['A', '', 'C', 'D'],
                ]],
            ])
            ->assertSessionHasErrors('questions.0.options.1');

        $this->assertDatabaseCount('exam_papers', 0);
    }

    public function test_multiple_choice_questions_require_a_correct_answer_to_be_selected(): void
    {
        $this->actingAs(User::factory()->create());
        $exam = $this->createExam();

        $this->from(route('papers.create'))
            ->post(route('papers.store'), [
                'exam_id' => $exam->id,
                'duration_minutes' => 90,
                'title' => 'Unmarked answer',
                'questions' => [[
                    'text' => 'Choose an answer.',
                    'marks' => 10,
                    'type' => 'multiple_choice',
                    'options' => ['A', 'B', 'C', 'D'],
                ]],
            ])
            ->assertSessionHasErrors('questions.0.correct_options');

        $this->assertDatabaseCount('exam_papers', 0);
    }

    public function test_exam_total_cannot_change_while_a_question_paper_exists(): void
    {
        $this->actingAs(User::factory()->create());
        $exam = $this->createExam();
        $exam->papers()->create([
            'title' => 'Final paper',
            'questions' => [['text' => 'A question.', 'marks' => 10]],
        ]);

        $this->from(route('exams.edit', $exam))
            ->put(route('exams.update', $exam), [
                'name' => $exam->name,
                'subject' => $exam->subject,
                'school_class_id' => $exam->school_class_id,
                'exam_date' => $exam->exam_date->toDateString(),
                'start_time' => null,
                'duration_minutes' => $exam->duration_minutes,
                'total_marks' => 12,
                'pass_marks' => 4,
                'type' => $exam->type,
                'description' => null,
            ])
            ->assertSessionHasErrors('total_marks');

        $this->assertDatabaseHas('exams', ['id' => $exam->id, 'total_marks' => 10]);
    }

    private function createExam(): Exam
    {
        $schoolClass = SchoolClass::create(['name' => 'Grade 8']);

        return Exam::create([
            'name' => 'Final exam',
            'subject' => 'Mathematics',
            'school_class_id' => $schoolClass->id,
            'exam_date' => now()->addWeek()->toDateString(),
            'duration_minutes' => 90,
            'total_marks' => 10,
            'pass_marks' => 4,
            'type' => 'final',
        ]);
    }
}
