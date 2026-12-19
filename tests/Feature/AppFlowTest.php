<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\GameChange;
use App\Models\PatchNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppFlowTest extends TestCase
{
    use RefreshDatabase;

    private function game(array $attributes = []): Game
    {
        return Game::create(array_merge([
            'name' => 'Game Uji',
            'genre' => 'Testing',
            'developer' => 'QA',
            'description' => 'Game untuk uji otomatis.',
        ], $attributes));
    }

    private function patchNote(Game $game, array $attributes = []): PatchNote
    {
        return $game->patchNotes()->create(array_merge([
            'version' => '1.0.0',
            'title' => 'Patch Uji',
            'release_date' => '2026-12-01',
            'summary' => 'Ringkasan uji.',
            'content' => 'Isi uji.',
        ], $attributes));
    }

    public function test_guest_root_redirects_to_patch_notes(): void
    {
        $this->get('/')->assertRedirect('/patch-notes');
    }

    public function test_authenticated_root_redirects_to_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect('/dashboard');
    }

    public function test_game_seeder_produces_expected_dataset_with_existing_covers(): void
    {
        $this->seed(\Database\Seeders\GameSeeder::class);

        $this->assertDatabaseCount('games', 4);
        $this->assertDatabaseCount('patch_notes', 9);
        $this->assertDatabaseCount('game_changes', 32);
        $this->assertDatabaseHas('games', ['name' => 'Counter-Strike 2', 'cover_url' => '/images/games/cs2.jpg']);

        foreach (Game::pluck('cover_url') as $cover) {
            $this->assertStringStartsWith('/images/games/', $cover);
            $this->assertFileExists(public_path(ltrim($cover, '/')));
        }
    }

    public function test_guest_cannot_access_protected_pages(): void
    {
        $game = $this->game();
        $note = $this->patchNote($game);

        $protected = [
            '/dashboard',
            '/profile',
            '/games/create',
            "/games/{$game->id}/edit",
            '/patch-notes/create',
            "/patch-notes/{$note->id}/edit",
        ];

        foreach ($protected as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_guest_can_read_public_pages_without_write_actions(): void
    {
        $user = User::factory()->create();
        $game = $this->game(['name' => 'Game Publik']);
        $note = $this->patchNote($game, ['title' => 'Patch Publik']);

        $publicPages = [
            '/patch-notes',
            "/patch-notes/{$note->id}",
            '/games',
            "/games/{$game->id}",
            '/analytics',
        ];

        foreach ($publicPages as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('Masuk')
                ->assertSee('Daftar')
                ->assertSee('Patch Notes')
                ->assertSee('Games')
                ->assertSee('Analytics')
                ->assertDontSee('Dashboard')
                ->assertDontSee('Logout')
                ->assertDontSee('Tambah')
                ->assertDontSee('Edit')
                ->assertDontSee('Hapus')
                ->assertDontSee('data-confirm', false)
                ->assertDontSee('id="confirm-dialog"', false)
                ->assertDontSee('Kelola daftar game')
                ->assertDontSee('Catat perubahan buff')
                ->assertDontSee($user->email);
        }

        $this->get('/games')->assertOk()->assertSee('Daftar game yang tersedia');
        $this->get('/patch-notes')->assertOk()->assertSee('Patch note terbaru dari tiap game.');
    }

    public function test_editor_sees_write_actions_on_public_pages(): void
    {
        $user = User::factory()->create();
        $game = $this->game(['name' => 'Game Editor']);
        $note = $this->patchNote($game, ['title' => 'Patch Editor']);

        $this->actingAs($user)->get('/games')
            ->assertOk()->assertSee('Kelola daftar game')->assertSee('Tambah Game')->assertSee('Edit')->assertSee('Hapus');

        $this->actingAs($user)->get("/games/{$game->id}")
            ->assertOk()->assertSee('Tambah Patch Note')->assertSee('Edit')->assertSee('Hapus');

        $this->actingAs($user)->get('/patch-notes')
            ->assertOk()->assertSee('Catat perubahan buff')->assertSee('Tambah Patch Note')->assertSee('Edit')->assertSee('Hapus');

        $this->actingAs($user)->get("/patch-notes/{$note->id}")
            ->assertOk()->assertSee('Edit Perubahan')->assertSee('Hapus');

        $this->actingAs($user)->get('/analytics')
            ->assertOk()->assertSee('Dashboard')->assertSee('Logout');
    }

    public function test_guest_writes_are_redirected_to_login_and_do_not_change_data(): void
    {
        $game = $this->game(['name' => 'Game Aman']);
        $note = $this->patchNote($game, ['title' => 'Patch Aman']);

        $this->post('/games', ['name' => 'Game Tamu'])->assertRedirect('/login');
        $this->put("/games/{$game->id}", ['name' => 'Game Diubah'])->assertRedirect('/login');
        $this->patch("/games/{$game->id}", ['name' => 'Game Diubah'])->assertRedirect('/login');
        $this->delete("/games/{$game->id}")->assertRedirect('/login');

        $this->post('/patch-notes', [
            'game_id' => $game->id,
            'version' => '9.9.9',
            'title' => 'Patch Tamu',
        ])->assertRedirect('/login');
        $this->put("/patch-notes/{$note->id}", ['version' => '9.9.9', 'title' => 'Patch Diubah'])->assertRedirect('/login');
        $this->patch("/patch-notes/{$note->id}", ['version' => '9.9.9', 'title' => 'Patch Diubah'])->assertRedirect('/login');
        $this->delete("/patch-notes/{$note->id}")->assertRedirect('/login');

        $this->assertDatabaseCount('games', 1);
        $this->assertDatabaseCount('patch_notes', 1);
        $this->assertDatabaseHas('games', ['id' => $game->id, 'name' => 'Game Aman']);
        $this->assertDatabaseHas('patch_notes', ['id' => $note->id, 'title' => 'Patch Aman']);
        $this->assertDatabaseMissing('games', ['name' => 'Game Tamu']);
        $this->assertDatabaseMissing('patch_notes', ['version' => '9.9.9']);
    }

    public function test_login_page_shows_demo_box_only_when_enabled(): void
    {
        config(['demo.enabled' => false]);
        $this->get('/login')->assertOk()->assertDontSee('Isi Akun Demo');

        config(['demo.enabled' => true, 'demo.email' => 'demo@contoh.test', 'demo.password' => 'rahasia']);
        $this->get('/login')->assertOk()->assertSee('Akun demo')->assertSee('Isi Akun Demo');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_returns_to_intended_page(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->get('/profile')->assertRedirect('/login');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/profile');

        $this->assertAuthenticatedAs($user);
    }

    public function test_dashboard_renders_real_data_and_upcoming_cards(): void
    {
        $user = User::factory()->create();
        $game = $this->game();
        $note = $this->patchNote($game);
        $note->changes()->create(['category' => 'buff', 'title' => 'Hero', 'description' => 'Buff uji.']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Total Game')
            ->assertSee('Patch Note Terbaru')
            ->assertSee('Aksi Cepat')
            ->assertSee('Daftar Game')
            ->assertSee('Fitur akan datang')
            ->assertSee('Akan datang');

        $this->assertSame(4, substr_count($response->getContent(), 'class="upcoming-card"'));
    }

    public function test_game_crud(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/games')->assertOk();

        $this->actingAs($user)
            ->post('/games', ['name' => 'Game Baru'])
            ->assertRedirect();

        $game = Game::where('name', 'Game Baru')->firstOrFail();

        $this->actingAs($user)->get("/games/{$game->id}")->assertOk()->assertSee('Game Baru');

        $this->actingAs($user)
            ->put("/games/{$game->id}", ['name' => 'Game Baru (edit)'])
            ->assertRedirect("/games/{$game->id}");

        $this->assertSame('Game Baru (edit)', $game->fresh()->name);

        $this->actingAs($user)->delete("/games/{$game->id}")->assertRedirect('/games');
        $this->assertDatabaseMissing('games', ['id' => $game->id]);
    }

    public function test_game_validation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/games', ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_game_cover_accepts_local_logo_path_and_http_url_only(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/games', ['name' => 'Dengan Logo', 'cover_url' => '/images/games/valorant.svg'])
            ->assertSessionHasNoErrors()
            ->assertRedirect();
        $game = Game::where('name', 'Dengan Logo')->firstOrFail();
        $this->assertSame('/images/games/valorant.svg', $game->cover_url);

        $this->actingAs($user)->get("/games/{$game->id}")->assertOk()->assertSee('/images/games/valorant.svg');

        $this->actingAs($user)
            ->post('/games', ['name' => 'URL Resmi', 'cover_url' => 'https://contoh.test/cover.jpg'])
            ->assertSessionHasNoErrors();

        foreach (['javascript:alert(1)', 'bukan-url', '/images/../.env', '/uploads/a.png'] as $bad) {
            $this->actingAs($user)
                ->post('/games', ['name' => 'Cover Salah', 'cover_url' => $bad])
                ->assertSessionHasErrors('cover_url');
        }
    }

    public function test_patch_note_crud_with_nested_changes(): void
    {
        $user = User::factory()->create();
        $game = $this->game();

        $this->actingAs($user)->post('/patch-notes', [
            'game_id' => $game->id,
            'version' => '2.0.0',
            'title' => 'Patch Besar',
            'release_date' => '2026-12-10',
            'summary' => 'Ringkasan.',
            'changes' => [
                ['category' => 'buff', 'title' => 'Hero A', 'description' => 'Buff A.'],
                ['category' => 'nerf', 'title' => 'Hero B', 'description' => 'Nerf B.'],
            ],
        ])->assertRedirect();

        $note = PatchNote::where('version', '2.0.0')->firstOrFail();
        $this->assertSame(2, $note->changes()->count());

        $keep = $note->changes()->where('category', 'buff')->firstOrFail();

        $this->actingAs($user)->put("/patch-notes/{$note->id}", [
            'game_id' => $game->id,
            'version' => '2.0.0',
            'title' => 'Patch Besar (edit)',
            'release_date' => '2026-12-10',
            'changes' => [
                ['id' => $keep->id, 'category' => 'fix', 'title' => 'Hero A', 'description' => 'Fix A (diedit).'],
                ['category' => 'fitur_baru', 'title' => 'Fitur C', 'description' => 'Fitur C baru.'],
            ],
        ])->assertRedirect("/patch-notes/{$note->id}");

        $note->refresh();
        $this->assertSame('Patch Besar (edit)', $note->title);
        $this->assertSame(2, $note->changes()->count());
        $this->assertDatabaseHas('game_changes', ['id' => $keep->id, 'category' => 'fix', 'description' => 'Fix A (diedit).']);
        $this->assertDatabaseMissing('game_changes', ['description' => 'Nerf B.']);

        $this->actingAs($user)->delete("/patch-notes/{$note->id}")->assertRedirect('/patch-notes');
        $this->assertDatabaseCount('game_changes', 0);
    }

    public function test_patch_note_filters_and_search(): void
    {
        $user = User::factory()->create();
        $gameA = $this->game(['name' => 'Alpha']);
        $gameB = $this->game(['name' => 'Beta']);
        $noteA = $this->patchNote($gameA, ['title' => 'Temuan Alpha']);
        $noteA->changes()->create(['category' => 'buff', 'description' => 'Buff A.']);
        $this->patchNote($gameB, ['title' => 'Temuan Beta']);

        $this->actingAs($user)
            ->get('/patch-notes?game_id='.$gameA->id)
            ->assertOk()->assertSee('Temuan Alpha')->assertDontSee('Temuan Beta');

        $this->actingAs($user)
            ->get('/patch-notes?category=nerf')
            ->assertOk()->assertDontSee('Temuan Alpha');

        $this->actingAs($user)
            ->get('/patch-notes?search=Alpha')
            ->assertOk()->assertSee('Temuan Alpha')->assertDontSee('Temuan Beta');
    }

    public function test_analytics_page_renders_chart_data(): void
    {
        $user = User::factory()->create();
        $game = $this->game();
        $note = $this->patchNote($game);
        $note->changes()->create(['category' => 'nerf', 'description' => 'Nerf uji.']);

        $this->actingAs($user)
            ->get('/analytics')
            ->assertOk()
            ->assertSee('Perubahan per Kategori')
            ->assertSee('PNT_ANALYTICS')
            ->assertSee('js/vendor/chart.umd.min.js')
            ->assertDontSee('cdn.jsdelivr.net')
            ->assertDontSee('fonts.googleapis.com')
            ->assertDontSee('machine learning', false);
    }

    public function test_pages_use_local_assets_without_cdn(): void
    {
        $user = User::factory()->create();

        $this->get('/login')->assertOk()
            ->assertSee('css/fonts.css')
            ->assertDontSee('fonts.googleapis.com')
            ->assertDontSee('fonts.gstatic.com');

        $this->actingAs($user)->get('/dashboard')->assertOk()
            ->assertSee('css/fonts.css')
            ->assertDontSee('fonts.googleapis.com')
            ->assertDontSee('cdn.jsdelivr.net');

        foreach ([
            'css/fonts.css' => 100,
            'js/vendor/chart.umd.min.js' => 100000,
            'fonts/plus-jakarta-sans.woff2' => 10000,
            'fonts/jetbrains-mono.woff2' => 10000,
        ] as $asset => $minBytes) {
            $this->assertFileExists(public_path($asset));
            $this->assertGreaterThan($minBytes, filesize(public_path($asset)), $asset);
        }
    }

    public function test_profile_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee($user->email);

        $this->actingAs($user)
            ->patch('/profile', ['name' => 'Nama Baru'])
            ->assertRedirect('/profile');

        $this->assertSame('Nama Baru', $user->fresh()->name);
    }
}
