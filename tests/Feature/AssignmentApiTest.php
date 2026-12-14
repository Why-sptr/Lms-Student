<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AssignmentApiTest extends TestCase
{
    private const STUDENT_ID = 'a70e8433-75ea-40e6-a287-071ab75f6c94';

    private const OTHER_STUDENT_ID = 'b70e8433-75ea-40e6-a287-071ab75f6c94';

    private const COURSE_ID = 'c70e8433-75ea-40e6-a287-071ab75f6c94';

    private const COURSE_CLASS_ID = 'd70e8433-75ea-40e6-a287-071ab75f6c94';

    private const ASSIGNMENT_ID = 'e70e8433-75ea-40e6-a287-071ab75f6c94';

    private const QUESTION_ONE_ID = 'f70e8433-75ea-40e6-a287-071ab75f6c94';

    private const QUESTION_TWO_ID = '170e8433-75ea-40e6-a287-071ab75f6c94';

    private const OPTION_ONE_CORRECT_ID = '270e8433-75ea-40e6-a287-071ab75f6c94';

    private const OPTION_ONE_WRONG_ID = '370e8433-75ea-40e6-a287-071ab75f6c94';

    private const OPTION_TWO_CORRECT_ID = '470e8433-75ea-40e6-a287-071ab75f6c94';

    private const OPTION_TWO_WRONG_ID = '570e8433-75ea-40e6-a287-071ab75f6c94';

    protected function setUp(): void
    {
        parent::setUp();

        $this->app['url']->forceRootUrl('http://localhost');
        $this->createSchema();
        $this->seedAssignment();
    }

    public function test_index_groups_assignments_and_work_form_hides_answer_keys(): void
    {
        $this->actingAs($this->student(), 'api')
            ->getJson('/api/assignments')
            ->assertOk()
            ->assertJsonPath('data.groups.0.course_class.id', self::COURSE_CLASS_ID)
            ->assertJsonPath('data.groups.0.assignments.0.is_submitted', false);

        DB::table('assignment_submissions')->insert([
            'id' => '670e8433-75ea-40e6-a287-071ab75f6c95',
            'assignment_id' => self::ASSIGNMENT_ID,
            'student_id' => self::STUDENT_ID,
            'submitted_at' => now(),
            'status' => 'SUBMITTED',
        ]);

        $this->getJson('/api/assignments')
            ->assertOk()
            ->assertJsonPath('data.groups.0.assignments.0.is_submitted', true);

        $response = $this->getJson('/api/assignments/'.self::ASSIGNMENT_ID.'/work')
            ->assertOk()
            ->assertJsonPath('data.submission.status', 'SUBMITTED');

        $this->assertArrayNotHasKey(
            'is_correct',
            $response->json('data.assignment.questions.0.options.0')
        );
    }

    public function test_authenticated_assignment_requests_are_audited_with_status_and_resource(): void
    {
        $this->actingAs($this->student(), 'api')
            ->getJson('/api/assignments/'.self::ASSIGNMENT_ID)
            ->assertOk();

        $this->getJson('/api/assignments/unknown-assignment-id')
            ->assertNotFound();

        $logs = DB::table('audit_logs')->where('action', 'api.assignments.show')->get();
        $this->assertCount(2, $logs);

        $successLog = $logs->first(function ($log) {
            $description = json_decode($log->description, true);

            return $description['resource_id'] === self::ASSIGNMENT_ID;
        });
        $this->assertNotNull($successLog);
        $this->assertSame(self::STUDENT_ID, $successLog->user_id);
        $this->assertSame('GET', json_decode($successLog->description, true)['http_method']);
        $this->assertSame(200, json_decode($successLog->description, true)['http_status']);

        $notFoundLog = $logs->first(function ($log) {
            $description = json_decode($log->description, true);

            return $description['resource_id'] === 'unknown-assignment-id';
        });
        $this->assertNotNull($notFoundLog);
        $this->assertSame(404, json_decode($notFoundLog->description, true)['http_status']);
    }

    public function test_detail_is_limited_to_enrolled_students_and_hides_answer_keys(): void
    {
        $this->actingAs($this->student(), 'api')
            ->getJson('/api/assignments/'.self::ASSIGNMENT_ID)
            ->assertOk()
            ->assertJsonPath('data.assignment.id', self::ASSIGNMENT_ID);

        $response = $this->getJson('/api/assignments/'.self::ASSIGNMENT_ID);
        $this->assertArrayNotHasKey(
            'is_correct',
            $response->json('data.assignment.questions.0.options.0')
        );

        $this->actingAs($this->student(self::OTHER_STUDENT_ID), 'api')
            ->getJson('/api/assignments/'.self::ASSIGNMENT_ID)
            ->assertNotFound()
            ->assertJsonPath('code', 404);
    }

    public function test_submission_saves_answers_and_auto_grades_all_multiple_choice_questions(): void
    {
        $response = $this->actingAs($this->student(), 'api')
            ->postJson('/api/assignments/'.self::ASSIGNMENT_ID.'/submit', [
                'question_'.self::QUESTION_ONE_ID => self::OPTION_ONE_CORRECT_ID,
                'question_'.self::QUESTION_TWO_ID => self::OPTION_TWO_WRONG_ID,
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('code', 201)
            ->assertJsonPath('data.submission.status', 'GRADED')
            ->assertJsonPath('data.submission.score', 50);

        $this->assertDatabaseHas('assignment_answers', [
            'question_id' => self::QUESTION_ONE_ID,
            'option_id' => self::OPTION_ONE_CORRECT_ID,
            'is_correct' => true,
        ]);
        $this->assertDatabaseHas('assignment_answers', [
            'question_id' => self::QUESTION_TWO_ID,
            'option_id' => self::OPTION_TWO_WRONG_ID,
            'is_correct' => false,
        ]);
        $this->assertArrayNotHasKey(
            'is_correct',
            $response->json('data.submission.answers.0')
        );

        $this->postJson('/api/assignments/'.self::ASSIGNMENT_ID.'/submit', [
            'question_'.self::QUESTION_ONE_ID => self::OPTION_ONE_CORRECT_ID,
            'question_'.self::QUESTION_TWO_ID => self::OPTION_TWO_CORRECT_ID,
        ])
            ->assertStatus(409)
            ->assertJsonPath('code', 409);
    }

    public function test_multiple_choice_answers_must_belong_to_their_question(): void
    {
        $this->actingAs($this->student(), 'api')
            ->postJson('/api/assignments/'.self::ASSIGNMENT_ID.'/submit', [
                'question_'.self::QUESTION_ONE_ID => self::OPTION_TWO_CORRECT_ID,
                'question_'.self::QUESTION_TWO_ID => self::OPTION_TWO_CORRECT_ID,
            ])
            ->assertStatus(400)
            ->assertJsonPath('code', 400)
            ->assertJsonStructure([
                'errors' => ['question_'.self::QUESTION_ONE_ID],
            ]);

        $this->assertDatabaseCount('assignment_submissions', 0);
    }

    public function test_put_updates_only_an_existing_ungraded_submission(): void
    {
        $this->actingAs($this->student(), 'api')
            ->putJson('/api/assignments/'.self::ASSIGNMENT_ID.'/submission', [
                'question_'.self::QUESTION_ONE_ID => self::OPTION_ONE_CORRECT_ID,
                'question_'.self::QUESTION_TWO_ID => self::OPTION_TWO_CORRECT_ID,
            ])
            ->assertNotFound()
            ->assertJsonPath('code', 404);

        $submissionId = $this->createSubmission();
        $oldAnswerId = '670e8433-75ea-40e6-a287-071ab75f6c96';
        DB::table('assignment_answers')->insert([
            'id' => $oldAnswerId,
            'submission_id' => $submissionId,
            'question_id' => self::QUESTION_ONE_ID,
            'option_id' => self::OPTION_ONE_WRONG_ID,
            'is_correct' => false,
        ]);

        $this->putJson('/api/assignments/'.self::ASSIGNMENT_ID.'/submission', [
            'question_'.self::QUESTION_ONE_ID => self::OPTION_ONE_CORRECT_ID,
            'question_'.self::QUESTION_TWO_ID => self::OPTION_TWO_CORRECT_ID,
        ])
            ->assertOk()
            ->assertJsonPath('code', 200)
            ->assertJsonPath('data.submission.status', 'GRADED')
            ->assertJsonPath('data.submission.score', 100);

        $this->assertNotNull(
            DB::table('assignment_answers')->where('id', $oldAnswerId)->value('deleted_at')
        );
        $this->assertSame(
            2,
            DB::table('assignment_answers')->where('submission_id', $submissionId)->whereNull('deleted_at')->count()
        );
    }

    public function test_put_multipart_updates_submission_and_stores_uploaded_file(): void
    {
        Storage::fake('public');
        $this->createSubmission();
        $boundary = 'assignment-update-boundary';
        $body = '';
        foreach ([
            'question_'.self::QUESTION_ONE_ID => self::OPTION_ONE_CORRECT_ID,
            'question_'.self::QUESTION_TWO_ID => self::OPTION_TWO_CORRECT_ID,
        ] as $name => $value) {
            $body .= '--'.$boundary."\r\n";
            $body .= 'Content-Disposition: form-data; name="'.$name."\"\r\n\r\n";
            $body .= $value."\r\n";
        }
        $body .= '--'.$boundary."\r\n";
        $body .= "Content-Disposition: form-data; name=\"submission_file\"; filename=\"student-work.txt\"\r\n";
        $body .= "Content-Type: text/plain\r\n\r\n";
        $body .= "Student work\r\n";
        $body .= '--'.$boundary."--\r\n";

        $response = $this->actingAs($this->student(), 'api')
            ->call(
                'PUT',
                '/api/assignments/'.self::ASSIGNMENT_ID.'/submission',
                [],
                [],
                [],
                [
                    'CONTENT_TYPE' => 'multipart/form-data; boundary='.$boundary,
                    'HTTP_ACCEPT' => 'application/json',
                ],
                $body
            );

        $response
            ->assertOk()
            ->assertJsonPath('code', 200)
            ->assertJsonPath('data.submission.status', 'GRADED');

        $filePath = $response->json('data.submission.file_path');
        $this->assertNotEmpty($filePath);
        $this->assertTrue(Storage::disk('public')->exists($filePath));
    }

    public function test_delete_soft_deletes_submission_and_answers_and_removes_its_file(): void
    {
        Storage::fake('public');
        $filePath = 'assignments/submissions/student-work.txt';
        Storage::disk('public')->put($filePath, 'student work');

        $submissionId = $this->createSubmission('SUBMITTED', $filePath);
        $answerId = '670e8433-75ea-40e6-a287-071ab75f6c97';
        DB::table('assignment_answers')->insert([
            'id' => $answerId,
            'submission_id' => $submissionId,
            'question_id' => self::QUESTION_ONE_ID,
            'option_id' => self::OPTION_ONE_CORRECT_ID,
            'is_correct' => true,
        ]);

        $this->actingAs($this->student(), 'api')
            ->deleteJson('/api/assignments/'.self::ASSIGNMENT_ID.'/submission')
            ->assertOk()
            ->assertJsonPath('code', 200)
            ->assertJsonPath('data.submission_id', $submissionId);

        $this->assertNotNull(
            DB::table('assignment_submissions')->where('id', $submissionId)->value('deleted_at')
        );
        $this->assertNotNull(
            DB::table('assignment_answers')->where('id', $answerId)->value('deleted_at')
        );
        Storage::disk('public')->assertMissing($filePath);
    }

    public function test_graded_submission_cannot_be_updated_or_deleted(): void
    {
        $this->createSubmission('GRADED');
        $payload = [
            'question_'.self::QUESTION_ONE_ID => self::OPTION_ONE_CORRECT_ID,
            'question_'.self::QUESTION_TWO_ID => self::OPTION_TWO_CORRECT_ID,
        ];

        $this->actingAs($this->student(), 'api')
            ->putJson('/api/assignments/'.self::ASSIGNMENT_ID.'/submission', $payload)
            ->assertStatus(409)
            ->assertJsonPath('code', 409);

        $this->deleteJson('/api/assignments/'.self::ASSIGNMENT_ID.'/submission')
            ->assertStatus(409)
            ->assertJsonPath('code', 409);

        $this->assertDatabaseHas('assignment_submissions', [
            'assignment_id' => self::ASSIGNMENT_ID,
            'student_id' => self::STUDENT_ID,
            'status' => 'GRADED',
            'deleted_at' => null,
        ]);
    }

    public function test_submission_cannot_be_updated_or_deleted_after_deadline(): void
    {
        $this->createSubmission();
        DB::table('assignments')
            ->where('id', self::ASSIGNMENT_ID)
            ->update(['due_date' => now()->subMinute()]);
        $payload = [
            'question_'.self::QUESTION_ONE_ID => self::OPTION_ONE_CORRECT_ID,
            'question_'.self::QUESTION_TWO_ID => self::OPTION_TWO_CORRECT_ID,
        ];

        $this->actingAs($this->student(), 'api')
            ->putJson('/api/assignments/'.self::ASSIGNMENT_ID.'/submission', $payload)
            ->assertStatus(409)
            ->assertJsonPath('code', 409);

        $this->deleteJson('/api/assignments/'.self::ASSIGNMENT_ID.'/submission')
            ->assertStatus(409)
            ->assertJsonPath('code', 409);

        $this->assertDatabaseHas('assignment_submissions', [
            'assignment_id' => self::ASSIGNMENT_ID,
            'student_id' => self::STUDENT_ID,
            'status' => 'SUBMITTED',
            'deleted_at' => null,
        ]);
    }

    private function student(string $id = self::STUDENT_ID): User
    {
        $student = new User;
        $student->setAttribute('id', $id);

        return $student;
    }

    private function createSubmission(string $status = 'SUBMITTED', ?string $filePath = null): string
    {
        $submissionId = '670e8433-75ea-40e6-a287-071ab75f6c95';
        DB::table('assignment_submissions')->insert([
            'id' => $submissionId,
            'assignment_id' => self::ASSIGNMENT_ID,
            'student_id' => self::STUDENT_ID,
            'submitted_at' => now(),
            'file_path' => $filePath,
            'status' => $status,
        ]);

        return $submissionId;
    }

    private function seedAssignment(): void
    {
        DB::table('courses')->insert([
            'id' => self::COURSE_ID,
            'title' => 'Course',
            'slug' => 'course',
        ]);
        DB::table('course_classes')->insert([
            'id' => self::COURSE_CLASS_ID,
            'course_id' => self::COURSE_ID,
            'title' => 'Class A',
        ]);
        DB::table('enrollments')->insert([
            'id' => '670e8433-75ea-40e6-a287-071ab75f6c94',
            'student_id' => self::STUDENT_ID,
            'course_class_id' => self::COURSE_CLASS_ID,
            'is_active' => true,
        ]);
        DB::table('assignments')->insert([
            'id' => self::ASSIGNMENT_ID,
            'course_class_id' => self::COURSE_CLASS_ID,
            'title' => 'Quiz',
            'description' => 'Multiple choice quiz',
            'question_type' => 'QUIZ',
            'due_date' => now()->addDay(),
            'max_score' => 100,
            'order_no' => 1,
        ]);
        DB::table('assignment_questions')->insert([
            [
                'id' => self::QUESTION_ONE_ID,
                'assignment_id' => self::ASSIGNMENT_ID,
                'question_text' => 'Question one?',
                'question_type' => 'MULTIPLE_CHOICE',
                'order_no' => 1,
            ],
            [
                'id' => self::QUESTION_TWO_ID,
                'assignment_id' => self::ASSIGNMENT_ID,
                'question_text' => 'Question two?',
                'question_type' => 'MULTIPLE_CHOICE',
                'order_no' => 2,
            ],
        ]);
        DB::table('assignment_options')->insert([
            [
                'id' => self::OPTION_ONE_CORRECT_ID,
                'question_id' => self::QUESTION_ONE_ID,
                'option_text' => 'Right answer one',
                'is_correct' => true,
            ],
            [
                'id' => self::OPTION_ONE_WRONG_ID,
                'question_id' => self::QUESTION_ONE_ID,
                'option_text' => 'Wrong answer one',
                'is_correct' => false,
            ],
            [
                'id' => self::OPTION_TWO_CORRECT_ID,
                'question_id' => self::QUESTION_TWO_ID,
                'option_text' => 'Right answer two',
                'is_correct' => true,
            ],
            [
                'id' => self::OPTION_TWO_WRONG_ID,
                'question_id' => self::QUESTION_TWO_ID,
                'option_text' => 'Wrong answer two',
                'is_correct' => false,
            ],
        ]);
    }

    private function createSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->char('id', 36)->primary();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('title');
            $table->string('slug');
            $table->softDeletes();
        });

        Schema::create('course_classes', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('course_id', 36);
            $table->string('title');
            $table->softDeletes();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('student_id', 36);
            $table->char('course_class_id', 36);
            $table->boolean('is_active');
            $table->softDeletes();
        });

        Schema::create('assignments', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('course_class_id', 36);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('question_type');
            $table->dateTime('due_date')->nullable();
            $table->integer('max_score');
            $table->integer('order_no')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assignment_questions', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('assignment_id', 36);
            $table->text('question_text');
            $table->string('question_type');
            $table->integer('order_no')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assignment_options', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('question_id', 36);
            $table->string('option_text');
            $table->boolean('is_correct');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('assignment_id', 36);
            $table->char('student_id', 36);
            $table->dateTime('submitted_at')->nullable();
            $table->string('file_path')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->string('status');
            $table->text('feedback')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assignment_answers', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('submission_id', 36);
            $table->char('question_id', 36);
            $table->text('answer_text')->nullable();
            $table->char('option_id', 36)->nullable();
            $table->boolean('is_correct')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('user_id', 36)->nullable();
            $table->string('action');
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
