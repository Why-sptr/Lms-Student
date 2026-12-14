<?php

namespace Tests\Feature;

use App\Support\ApiResponse;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ApiResponseTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app['url']->forceRootUrl('http://localhost');
    }

    public function test_success_helper_supports_created_responses(): void
    {
        $response = ApiResponse::success('Data berhasil dibuat.', ['id' => 'resource-id'], 201);

        $this->assertSame(201, $response->getStatusCode());
        $this->assertSame([
            'success' => true,
            'code' => 201,
            'message' => 'Data berhasil dibuat.',
            'data' => ['id' => 'resource-id'],
        ], $response->getData(true));
    }

    public function test_post_success_responses_use_201_and_get_success_responses_use_200(): void
    {
        Route::post('/api/testing/post-success', fn () => ApiResponse::success('Berhasil.'));
        Route::get('/api/testing/get-success', fn () => ApiResponse::success('Berhasil.'));

        $this->postJson('/api/testing/post-success')
            ->assertCreated()
            ->assertJsonPath('code', 201);

        $this->getJson('/api/testing/get-success')
            ->assertOk()
            ->assertJsonPath('code', 200);
    }

    public function test_validation_errors_use_the_standard_400_response(): void
    {
        $this->postJson('/api/login', [])
            ->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 400)
            ->assertJsonPath('message', 'Data yang dikirim tidak valid.')
            ->assertJsonStructure(['errors' => ['email', 'password']]);
    }

    public function test_unsupported_content_type_uses_the_standard_415_response(): void
    {
        $this->call(
            'POST',
            '/api/login',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'text/plain', 'HTTP_ACCEPT' => 'application/json'],
            '{"email":"student@example.com"}'
        )
            ->assertStatus(415)
            ->assertExactJson([
                'success' => false,
                'code' => 415,
                'message' => 'Content-Type tidak didukung.',
                'errors' => [],
            ]);
    }

    public function test_malformed_json_uses_the_standard_400_response(): void
    {
        $this->call(
            'POST',
            '/api/login',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'],
            '{"email":'
        )
            ->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 400)
            ->assertJsonPath('message', 'Format JSON tidak valid.');
    }

    public function test_authentication_errors_use_the_standard_401_response(): void
    {
        $this->getJson('/api/user')
            ->assertStatus(401)
            ->assertExactJson([
                'success' => false,
                'code' => 401,
                'message' => 'Token autentikasi tidak ada atau tidak valid.',
                'errors' => [],
            ]);

        $this->getJson('/api/courses')
            ->assertStatus(401)
            ->assertJsonPath('code', 401);
    }

    public function test_three_failed_api_logins_block_the_email_and_ip_for_ten_minutes(): void
    {
        foreach (['admins', 'teachers', 'users'] as $tableName) {
            Schema::create($tableName, function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->string('name');
                $table->string('email');
                $table->string('password')->nullable();
                $table->boolean('is_active')->default(true);
            });
        }

        $email = 'lockout@example.com';
        DB::table('users')->insert([
            'id' => 'f70e8433-75ea-40e6-a287-071ab75f6c94',
            'name' => 'Test Student',
            'email' => $email,
            'password' => Hash::make('correct-password'),
            'is_active' => true,
        ]);

        $identity = hash('sha256', strtolower($email).'|127.0.0.1');
        RateLimiter::clear('api-login:attempts:'.$identity);
        RateLimiter::clear('api-login:blocked:'.$identity);

        $this->postJson('/api/login', ['email' => $email, 'password' => 'wrong-password'])
            ->assertStatus(401);
        $this->postJson('/api/login', ['email' => $email, 'password' => 'wrong-password'])
            ->assertStatus(401);

        $blockedResponse = $this->postJson('/api/login', [
            'email' => $email,
            'password' => 'wrong-password',
        ]);

        $blockedResponse
            ->assertStatus(429)
            ->assertJsonPath('code', 429);

        $this->assertGreaterThan(0, (int) $blockedResponse->headers->get('Retry-After'));
        $this->assertLessThanOrEqual(600, (int) $blockedResponse->headers->get('Retry-After'));

        $this->postJson('/api/login', ['email' => $email, 'password' => 'correct-password'])
            ->assertStatus(429);
    }

    public function test_missing_routes_and_wrong_methods_use_standard_responses(): void
    {
        $this->getJson('/api/does-not-exist')
            ->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 404);

        $this->putJson('/api/login', [])
            ->assertStatus(405)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 405);
    }

    public function test_internal_api_errors_do_not_expose_exception_details(): void
    {
        Route::get('/api/testing/internal-error', function () {
            throw new \RuntimeException('Sensitive internal detail.');
        })->middleware('api');

        $this->getJson('/api/testing/internal-error')
            ->assertStatus(500)
            ->assertExactJson([
                'success' => false,
                'code' => 500,
                'message' => 'Terjadi kesalahan internal.',
                'errors' => [],
            ]);
    }
}
