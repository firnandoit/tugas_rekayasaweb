<?php

namespace Tests\Feature\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class PostCrudTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedPermissions();
    }

    public function test_guest_cannot_create_posts(): void
    {
        $this->postJson(route('admin.posts.store'), ['title' => 'Berita'])->assertUnauthorized();
    }

    public function test_authorized_user_can_create_a_post(): void
    {
        $user = $this->userWithRole('Super Admin');

        $response = $this->actingAs($user)->postJson(route('admin.posts.store'), [
            'title' => 'Berita Uji Coba',
            'excerpt' => 'Ringkasan berita uji coba.',
            'content' => '<p>Isi berita uji coba.</p>',
            'status' => 'published',
            'tags_text' => 'PPDB, Prestasi',
        ]);

        $response->assertOk()->assertJson(['message' => 'Data berhasil ditambahkan.']);

        $post = Post::where('title', 'Berita Uji Coba')->firstOrFail();

        $this->assertSame('published', $post->status);
        $this->assertSame('berita-uji-coba', $post->slug);
        $this->assertNotNull($post->published_at);
        $this->assertSame($user->id, $post->user_id);
        $this->assertEqualsCanonicalizing(['PPDB', 'Prestasi'], $post->tags->pluck('name')->all());
    }

    public function test_post_creation_requires_a_title(): void
    {
        $user = $this->userWithRole('Super Admin');

        $this->actingAs($user)
            ->postJson(route('admin.posts.store'), ['content' => '<p>Tanpa judul</p>'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('title');
    }

    public function test_authorized_user_can_update_a_post(): void
    {
        $user = $this->userWithRole('Super Admin');
        $post = Post::create([
            'user_id' => $user->id,
            'title' => 'Judul Lama',
            'slug' => 'judul-lama',
            'content' => '<p>Lama</p>',
            'status' => 'draft',
        ]);

        $this->actingAs($user)->putJson(route('admin.posts.update', $post->id), [
            'title' => 'Judul Baru',
            'content' => '<p>Baru</p>',
            'status' => 'draft',
        ])->assertOk();

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Judul Baru']);
    }

    public function test_authorized_user_can_delete_a_post(): void
    {
        $user = $this->userWithRole('Super Admin');
        $post = Post::create([
            'user_id' => $user->id,
            'title' => 'Akan Dihapus',
            'slug' => 'akan-dihapus',
            'content' => '<p>Hapus</p>',
            'status' => 'draft',
        ]);

        $this->actingAs($user)
            ->deleteJson(route('admin.posts.destroy', $post->id))
            ->assertOk();

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_guru_only_sees_their_own_posts(): void
    {
        $guru = $this->userWithRole('Guru');
        $other = User::factory()->create();

        Post::create([
            'user_id' => $guru->id,
            'title' => 'Punya Guru',
            'slug' => 'punya-guru',
            'content' => '<p>x</p>',
            'status' => 'draft',
        ]);

        Post::create([
            'user_id' => $other->id,
            'title' => 'Punya Orang Lain',
            'slug' => 'punya-orang-lain',
            'content' => '<p>x</p>',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($guru)->get(route('admin.posts.index'));

        $response->assertOk();
        $response->assertSee('Punya Guru');
        $response->assertDontSee('Punya Orang Lain');
    }
}
