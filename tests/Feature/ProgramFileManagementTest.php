<?php

namespace Tests\Feature;

use App\Models\Program;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramFileManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_task_01_programs_table_has_nullable_image_column_and_fillable_model(): void
    {
        $this->assertTrue(Schema::hasColumn('programs', 'image'));

        $program = Program::create([
            'nama' => 'Patagonia Private Glacier Camp',
            'deskripsi' => 'Ekspedisi helikopter privat menuju gletser Patagonia.',
            'image' => 'programs/patagonia-glacier.jpg',
        ]);

        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'image' => 'programs/patagonia-glacier.jpg',
        ]);

        $programWithoutImage = Program::create([
            'nama' => 'Reykjavik Geothermal Retreat',
            'deskripsi' => 'Retreat privat musim dingin di Islandia.',
        ]);

        $this->assertNull($programWithoutImage->image);
    }

    public function test_task_02_web_upload_stores_image_in_public_storage_and_saves_path(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('amalfi-yacht.jpg', 1200, 800)->size(512);

        $response = $this->post('/programs', [
            'nama' => 'Amalfi Private Superyacht Week',
            'deskripsi' => 'Pelayaran privat menyusuri Positano, Capri, dan Ravello.',
            'image' => $file,
        ]);

        $response->assertRedirect('/programs');
        $response->assertSessionHas('success');

        $program = Program::where('nama', 'Amalfi Private Superyacht Week')->first();
        $this->assertNotNull($program);
        $this->assertNotNull($program->image);
        $this->assertStringStartsWith('programs/', $program->image);
        Storage::disk('public')->assertExists($program->image);
    }

    public function test_task_03_rejects_request_without_image_file(): void
    {
        Storage::fake('public');

        $response = $this->from('/programs/create')->post('/programs', [
            'nama' => 'Program Tanpa Gambar',
            'deskripsi' => 'Request ini harus ditolak karena tidak menyertakan file gambar.',
        ]);

        $response->assertRedirect('/programs/create');
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('programs', [
            'nama' => 'Program Tanpa Gambar',
        ]);
    }

    public function test_task_03_rejects_non_image_file_upload(): void
    {
        Storage::fake('public');

        $pdfFile = UploadedFile::fake()->create('itinerary.pdf', 120, 'application/pdf');

        $response = $this->from('/programs/create')->post('/programs', [
            'nama' => 'Program File PDF',
            'deskripsi' => 'File non-gambar harus ditolak oleh validasi.',
            'image' => $pdfFile,
        ]);

        $response->assertRedirect('/programs/create');
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('programs', [
            'nama' => 'Program File PDF',
        ]);
    }

    public function test_task_03_rejects_image_larger_than_2048_kb(): void
    {
        Storage::fake('public');

        $oversizedImage = UploadedFile::fake()->image('oversized.jpg')->size(2500);

        $response = $this->from('/programs/create')->post('/programs', [
            'nama' => 'Program Gambar Oversize',
            'deskripsi' => 'Gambar lebih besar dari 2048 KB harus ditolak.',
            'image' => $oversizedImage,
        ]);

        $response->assertRedirect('/programs/create');
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('programs', [
            'nama' => 'Program Gambar Oversize',
        ]);
    }

    public function test_task_04_displays_uploaded_image_on_index_and_detail_pages(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('kyoto-ryokan.png', 1000, 600)->size(300);

        $this->post('/programs', [
            'nama' => 'Kyoto Private Tea Sanctuary',
            'deskripsi' => 'Akses tertutup ke taman Zen bersejarah di Kyoto.',
            'image' => $file,
        ])->assertRedirect('/programs');

        $program = Program::where('nama', 'Kyoto Private Tea Sanctuary')->firstOrFail();
        $expectedSrc = asset('storage/' . $program->image);

        $indexResponse = $this->get('/programs');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee($expectedSrc, false);
        $indexResponse->assertSee('alt="Kyoto Private Tea Sanctuary"', false);

        $detailResponse = $this->get("/programs/{$program->id}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($expectedSrc, false);
        $detailResponse->assertSee($program->image);
    }

    public function test_update_without_new_image_preserves_existing_image(): void
    {
        Storage::fake('public');

        $initialFile = UploadedFile::fake()->image('initial.jpg')->size(200);
        $this->post('/programs', [
            'nama' => 'Zurich Private Vault Tour',
            'deskripsi' => 'Kunjungan eksklusif di Zurich.',
            'image' => $initialFile,
        ]);

        $program = Program::where('nama', 'Zurich Private Vault Tour')->firstOrFail();
        $originalPath = $program->image;

        $response = $this->put("/programs/{$program->id}", [
            'nama' => 'Zurich Private Vault Tour (Updated)',
            'deskripsi' => 'Deskripsi diperbarui tanpa mengganti file gambar.',
        ]);

        $response->assertRedirect('/programs');
        $program->refresh();

        $this->assertSame($originalPath, $program->image);
        Storage::disk('public')->assertExists($originalPath);
    }

    public function test_update_with_new_image_replaces_old_file_in_storage(): void
    {
        Storage::fake('public');

        $oldFile = UploadedFile::fake()->image('old-chalet.jpg')->size(200);
        $this->post('/programs', [
            'nama' => 'Zermatt Heli-Chalet',
            'deskripsi' => 'Chalet privat musim dingin.',
            'image' => $oldFile,
        ]);

        $program = Program::where('nama', 'Zermatt Heli-Chalet')->firstOrFail();
        $oldPath = $program->image;

        $newFile = UploadedFile::fake()->image('new-chalet.jpg')->size(250);
        $response = $this->put("/programs/{$program->id}", [
            'nama' => 'Zermatt Heli-Chalet Premier',
            'deskripsi' => 'Chalet privat dengan gambar terbaru.',
            'image' => $newFile,
        ]);

        $response->assertRedirect('/programs');
        $program->refresh();

        $this->assertNotSame($oldPath, $program->image);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($program->image);
    }

    public function test_delete_program_removes_stored_image_file(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('temporary-yacht.jpg')->size(150);
        $this->post('/programs', [
            'nama' => 'Monaco Harbor Charter',
            'deskripsi' => 'Charter sementara untuk uji hapus file.',
            'image' => $file,
        ]);

        $program = Program::where('nama', 'Monaco Harbor Charter')->firstOrFail();
        $storedPath = $program->image;
        Storage::disk('public')->assertExists($storedPath);

        $this->delete("/programs/{$program->id}")->assertRedirect('/programs');

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_api_multipart_upload_with_jwt_stores_and_validates_image(): void
    {
        Storage::fake('public');

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'vip@bespoketravel.com',
            'password' => 'bespoke2026',
        ]);
        $token = (string) $loginResponse->json('access_token');

        $validImage = UploadedFile::fake()->image('santorini.jpg', 800, 600)->size(400);
        $createResponse = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'Accept' => 'application/json',
        ])->post('/api/programs', [
            'nama' => 'Santorini Caldera Private Villa',
            'deskripsi' => 'Vila eksklusif tepi kaldera dengan transfer helikopter.',
            'image' => $validImage,
        ]);

        $createResponse->assertStatus(201);
        $imagePath = (string) $createResponse->json('data.image');
        $this->assertStringStartsWith('programs/', $imagePath);
        $this->assertSame(asset('storage/' . $imagePath), $createResponse->json('data.image_url'));
        Storage::disk('public')->assertExists($imagePath);

        $invalidFile = UploadedFile::fake()->create('malicious.txt', 50, 'text/plain');
        $invalidResponse = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'Accept' => 'application/json',
        ])->post('/api/programs', [
            'nama' => 'Invalid API Upload',
            'deskripsi' => 'Harus gagal validasi.',
            'image' => $invalidFile,
        ]);

        $invalidResponse->assertStatus(422);
        $invalidResponse->assertJsonValidationErrors(['image']);
    }
}

