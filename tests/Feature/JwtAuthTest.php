<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use App\Services\JwtService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JwtAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Task 01: Login dengan email & password benar berhasil mengembalikan JWT Bearer Token.
     */
    public function test_login_with_valid_credentials_returns_jwt_token(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'vip@bespoketravel.com',
            'password' => 'bespoke2026',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'token_type' => 'bearer',
            'user' => [
                'name' => 'Alexander Dubois',
                'email' => 'vip@bespoketravel.com',
            ],
        ]);
        $response->assertJsonStructure([
            'status',
            'message',
            'access_token',
            'token_type',
            'expires_in',
            'user' => ['id', 'name', 'email'],
        ]);

        $token = (string) $response->json('access_token');
        $segments = explode('.', $token);
        $this->assertCount(3, $segments, 'JWT harus terdiri dari 3 segmen (header.payload.signature).');
        $this->assertStringStartsWith('eyJ', $token);
    }

    /**
     * Task 01: Login dengan password salah ditolak (401 Unauthorized).
     */
    public function test_login_with_wrong_password_returns_401(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'vip@bespoketravel.com',
            'password' => 'password-salah',
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Password salah.',
        ]);
    }

    /**
     * Task 01: Login dengan email tidak terdaftar ditolak (401 Unauthorized).
     */
    public function test_login_with_unknown_user_returns_401(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'tidak-ada@bespoketravel.com',
            'password' => 'bespoke2026',
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'status' => 'error',
            'message' => 'User tidak ditemukan.',
        ]);
    }

    /**
     * Task 01: Validasi input login kosong / format email tidak valid mengembalikan 422.
     */
    public function test_login_validation_fails_returns_422(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'bukan-email',
            'password' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email', 'password']);
    }

    /**
     * Task 02 & Task 03 (Step 04): Request GET /api/programs tanpa token ditolak (401 Unauthorized).
     */
    public function test_get_programs_without_token_returns_401_unauthorized(): void
    {
        $response = $this->getJson('/api/programs');

        $response->assertStatus(401);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Unauthorized',
        ]);
    }

    /**
     * Task 02 & Task 03 (Step 05): Request GET /api/programs dengan token invalid ditolak (401 Token invalid).
     */
    public function test_get_programs_with_invalid_token_returns_401_token_invalid(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer invalidtoken',
        ])->getJson('/api/programs');

        $response->assertStatus(401);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Token invalid',
        ]);
    }

    /**
     * Task 02: Token JWT yang dimodifikasi payload-nya ditolak (401 Token invalid).
     */
    public function test_get_programs_with_tampered_jwt_signature_returns_401(): void
    {
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'vip@bespoketravel.com',
            'password' => 'bespoke2026',
        ]);

        $token = (string) $loginResponse->json('access_token');
        [$header, $payload, $signature] = explode('.', $token);
        $tamperedPayload = rtrim(strtr(base64_encode(json_encode(['sub' => 999, 'exp' => time() + 3600])), '+/', '-_'), '=');
        $tamperedToken = "{$header}.{$tamperedPayload}.{$signature}";

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$tamperedToken}",
        ])->getJson('/api/programs');

        $response->assertStatus(401);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Token invalid',
        ]);
    }

    /**
     * Task 02: Token JWT yang sudah kedaluwarsa ditolak (401 Token expired).
     */
    public function test_get_programs_with_expired_jwt_returns_401(): void
    {
        $user = User::where('email', 'vip@bespoketravel.com')->firstOrFail();
        $expiredToken = app(JwtService::class)->generateToken($user, -60);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$expiredToken}",
        ])->getJson('/api/programs');

        $response->assertStatus(401);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Token expired',
        ]);
    }

    /**
     * Task 02: Seluruh endpoint Program API (GET, POST, GET/{id}, PUT/{id}, DELETE/{id})
     * menolak request tanpa token (401 Unauthorized).
     */
    public function test_all_program_endpoints_reject_requests_without_token(): void
    {
        $program = Program::firstOrFail();

        $this->getJson('/api/programs')->assertStatus(401)->assertJson(['message' => 'Unauthorized']);
        $this->postJson('/api/programs', [
            'nama' => 'Tanpa Token',
            'deskripsi' => 'Harus ditolak middleware.',
        ])->assertStatus(401)->assertJson(['message' => 'Unauthorized']);
        $this->getJson("/api/programs/{$program->id}")->assertStatus(401)->assertJson(['message' => 'Unauthorized']);
        $this->putJson("/api/programs/{$program->id}", [
            'nama' => 'Update Tanpa Token',
            'deskripsi' => 'Harus ditolak middleware.',
        ])->assertStatus(401)->assertJson(['message' => 'Unauthorized']);
        $this->deleteJson("/api/programs/{$program->id}")->assertStatus(401)->assertJson(['message' => 'Unauthorized']);
    }

    /**
     * Task 02: Seluruh endpoint Program API menolak request dengan token invalid (401 Token invalid).
     */
    public function test_all_program_endpoints_reject_requests_with_invalid_token(): void
    {
        $program = Program::firstOrFail();
        $headers = ['Authorization' => 'Bearer invalidtoken'];

        $this->withHeaders($headers)->getJson('/api/programs')->assertStatus(401)->assertJson(['message' => 'Token invalid']);
        $this->withHeaders($headers)->postJson('/api/programs', [
            'nama' => 'Token Salah',
            'deskripsi' => 'Harus ditolak middleware.',
        ])->assertStatus(401)->assertJson(['message' => 'Token invalid']);
        $this->withHeaders($headers)->getJson("/api/programs/{$program->id}")->assertStatus(401)->assertJson(['message' => 'Token invalid']);
        $this->withHeaders($headers)->putJson("/api/programs/{$program->id}", [
            'nama' => 'Update Token Salah',
            'deskripsi' => 'Harus ditolak middleware.',
        ])->assertStatus(401)->assertJson(['message' => 'Token invalid']);
        $this->withHeaders($headers)->deleteJson("/api/programs/{$program->id}")->assertStatus(401)->assertJson(['message' => 'Token invalid']);
    }

    /**
     * Task 03 (End-to-End 5 Langkah):
     * 01 Login -> 02 Copy Token -> 03 Akses Protected API (/api/me & CRUD /api/programs) ->
     * 04 Remove Token (401 Unauthorized) -> 05 Invalid Token (401 Token invalid).
     */
    public function test_end_to_end_task_03_jwt_authentication_flow(): void
    {
        // Step 01: Login
        $login = $this->postJson('/api/login', [
            'email' => 'dahlah@contoh.com',
            'password' => 'kucing123',
        ]);
        $login->assertStatus(200);
        $login->assertJson(['token_type' => 'bearer']);

        // Step 02: Copy access_token ke header Authorization: Bearer <token>
        $token = (string) $login->json('access_token');
        $headers = ['Authorization' => "Bearer {$token}"];

        // Step 03a: Verifikasi profil terautentikasi via GET /api/me
        $me = $this->getJson('/api/me', $headers);
        $me->assertStatus(200);
        $me->assertJson([
            'status' => 'success',
            'data' => [
                'name' => 'Dragon',
                'email' => 'dahlah@contoh.com',
            ],
        ]);

        // Step 03b: GET /api/programs dengan token valid -> 200 OK
        $list = $this->getJson('/api/programs', $headers);
        $list->assertStatus(200);
        $list->assertJson(['status' => 'success']);

        // Step 03c: POST, PUT, DELETE /api/programs dengan token valid
        $created = $this->postJson('/api/programs', [
            'nama' => 'Patagonia Private Glacial Expedition',
            'deskripsi' => 'Ekspedisi gletser privat dengan jet charter dan lodge eksklusif.',
        ], $headers);
        $created->assertStatus(201);
        $programId = $created->json('data.id');

        $updated = $this->putJson("/api/programs/{$programId}", [
            'nama' => 'Patagonia Private Glacial Expedition (VIP)',
            'deskripsi' => 'Paket diperbarui dengan transfer helikopter privat.',
        ], $headers);
        $updated->assertStatus(200);

        $deleted = $this->deleteJson("/api/programs/{$programId}", [], $headers);
        $deleted->assertStatus(200);

        // Step 04: Remove token -> 401 Unauthorized
        $this->flushHeaders();
        $noToken = $this->getJson('/api/programs');
        $noToken->assertStatus(401);
        $noToken->assertJson(['message' => 'Unauthorized']);

        // Step 05: Invalid token -> 401 Token invalid
        $invalidToken = $this->getJson('/api/programs', [
            'Authorization' => 'Bearer invalidtoken',
        ]);
        $invalidToken->assertStatus(401);
        $invalidToken->assertJson(['message' => 'Token invalid']);
    }
}
