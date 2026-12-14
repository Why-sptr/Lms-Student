<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app['url']->forceRootUrl('http://localhost');
        $this->createSchema();
    }

    public function test_course_search_filters_enrolled_classes_and_supports_per_page(): void
    {
        $studentId = 'a70e8433-75ea-40e6-a287-071ab75f6c94';
        $student = new User;
        $student->setAttribute('id', $studentId);

        DB::table('courses')->insert([
            ['id' => 'b70e8433-75ea-40e6-a287-071ab75f6c94', 'title' => 'Biology Basics', 'slug' => 'biology-basics'],
            ['id' => 'c70e8433-75ea-40e6-a287-071ab75f6c94', 'title' => 'Chemistry Basics', 'slug' => 'chemistry-basics'],
        ]);
        DB::table('teachers')->insert([
            ['id' => 'd70e8433-75ea-40e6-a287-071ab75f6c94', 'name' => 'Sari'],
            ['id' => 'e70e8433-75ea-40e6-a287-071ab75f6c94', 'name' => 'Budi'],
        ]);
        DB::table('course_classes')->insert([
            [
                'id' => 'f70e8433-75ea-40e6-a287-071ab75f6c94',
                'course_id' => 'b70e8433-75ea-40e6-a287-071ab75f6c94',
                'teacher_id' => 'd70e8433-75ea-40e6-a287-071ab75f6c94',
                'title' => 'Biology Class A',
            ],
            [
                'id' => '170e8433-75ea-40e6-a287-071ab75f6c94',
                'course_id' => 'c70e8433-75ea-40e6-a287-071ab75f6c94',
                'teacher_id' => 'e70e8433-75ea-40e6-a287-071ab75f6c94',
                'title' => 'Chemistry Class B',
            ],
        ]);
        DB::table('enrollments')->insert([
            [
                'id' => '270e8433-75ea-40e6-a287-071ab75f6c94',
                'student_id' => $studentId,
                'course_class_id' => 'f70e8433-75ea-40e6-a287-071ab75f6c94',
                'is_active' => true,
                'progress_percentage' => 25,
            ],
            [
                'id' => '370e8433-75ea-40e6-a287-071ab75f6c94',
                'student_id' => $studentId,
                'course_class_id' => '170e8433-75ea-40e6-a287-071ab75f6c94',
                'is_active' => true,
                'progress_percentage' => 0,
            ],
        ]);

        $this->actingAs($student, 'api');

        $this->getJson('/api/courses?search=biology&per_page=1')
            ->assertOk()
            ->assertJsonPath('data.pagination.per_page', 1)
            ->assertJsonPath('data.pagination.total', 1)
            ->assertJsonPath('data.items.0.course_class.course.title', 'Biology Basics');

        $this->getJson('/api/courses?search=Budi')
            ->assertOk()
            ->assertJsonPath('data.pagination.total', 1)
            ->assertJsonPath('data.items.0.course_class.title', 'Chemistry Class B');
    }

    public function test_per_page_is_validated_and_capped_at_one_hundred(): void
    {
        $student = new User;
        $student->setAttribute('id', 'a70e8433-75ea-40e6-a287-071ab75f6c94');
        $this->actingAs($student, 'api');

        $this->getJson('/api/courses?per_page=101')
            ->assertStatus(400)
            ->assertJsonPath('code', 400)
            ->assertJsonStructure(['errors' => ['per_page']]);
    }

    public function test_search_without_matches_returns_404(): void
    {
        $student = new User;
        $student->setAttribute('id', 'a70e8433-75ea-40e6-a287-071ab75f6c94');
        $this->actingAs($student, 'api');

        $this->getJson('/api/courses?search=missing-course')
            ->assertStatus(404)
            ->assertJsonPath('code', 404)
            ->assertJsonPath('message', 'Kursus yang dicari tidak ditemukan.');
    }

    public function test_unfiltered_empty_course_list_remains_a_successful_empty_list(): void
    {
        $student = new User;
        $student->setAttribute('id', 'a70e8433-75ea-40e6-a287-071ab75f6c94');
        $this->actingAs($student, 'api');

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonPath('data.pagination.total', 0)
            ->assertJsonPath('data.items', []);
    }

    private function createSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->char('id', 36)->primary();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('student_id', 36);
            $table->char('course_class_id', 36);
            $table->boolean('is_active');
            $table->decimal('progress_percentage', 5, 2)->nullable();
            $table->decimal('final_grade', 5, 2)->nullable();
            $table->timestamp('enroll_date')->nullable();
            $table->softDeletes();
        });

        Schema::create('course_classes', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('course_id', 36);
            $table->char('teacher_id', 36)->nullable();
            $table->string('title');
            $table->softDeletes();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('title');
            $table->string('slug');
            $table->softDeletes();
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('name');
        });

        Schema::create('modules', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('course_class_id', 36);
            $table->softDeletes();
        });

        Schema::create('assignments', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('course_class_id', 36);
            $table->softDeletes();
        });
    }
}
