<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaStorageTest extends TestCase
{
    use RefreshDatabase;

    private function adminSession(): array
    {
        return [
            'admin_id' => 1,
            'admin_name' => 'Admin Toko Kue',
        ];
    }

    public function test_product_image_is_persisted_in_database_and_served_when_disk_file_is_missing(): void
    {
        Storage::fake('public');

        $response = $this->withSession($this->adminSession())
            ->post(route('admin.products.store'), [
                'name' => 'Cheesecake Blueberry',
                'category' => 'Cake',
                'description' => 'Cheesecake panggang lembut.',
                'price' => 38000,
                'is_available' => '1',
                'image' => UploadedFile::fake()->image('cake.jpg', 200, 200),
            ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();
        $this->assertNotNull($product->image);
        $this->assertDatabaseHas('stored_files', ['path' => $product->image]);

        // Simulate ephemeral container storage losing the file on disk.
        Storage::disk('public')->delete($product->image);
        Storage::disk('public')->assertMissing($product->image);

        $imageResponse = $this->get('/storage/'.$product->image);
        $imageResponse->assertOk();
        $imageResponse->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_updating_and_deleting_product_cleans_up_previous_stored_file(): void
    {
        Storage::fake('public');

        $this->withSession($this->adminSession())
            ->post(route('admin.products.store'), [
                'name' => 'Brownies',
                'category' => 'Brownies',
                'price' => 55000,
                'image' => UploadedFile::fake()->image('old.png', 100, 100),
            ]);

        $product = Product::firstOrFail();
        $oldPath = $product->image;

        $this->withSession($this->adminSession())
            ->put(route('admin.products.update', $product), [
                'name' => 'Brownies',
                'category' => 'Brownies',
                'price' => 60000,
                'image' => UploadedFile::fake()->image('new.png', 100, 100),
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertNotEquals($oldPath, $product->image);
        $this->assertDatabaseMissing('stored_files', ['path' => $oldPath]);
        $this->assertDatabaseHas('stored_files', ['path' => $product->image]);

        $this->withSession($this->adminSession())
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('stored_files', ['path' => $product->image]);
    }

    public function test_gallery_article_and_profile_uploads_are_served_from_storage_route(): void
    {
        Storage::fake('public');

        $this->withSession($this->adminSession())
            ->post(route('admin.galleries.store'), [
                'title' => 'Etalase Kue',
                'image' => UploadedFile::fake()->image('gallery.png', 120, 120),
            ])
            ->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::firstOrFail();
        Storage::disk('public')->delete($gallery->image);
        $this->get('/storage/'.$gallery->image)->assertOk();

        $this->withSession($this->adminSession())
            ->post(route('admin.articles.store'), [
                'title' => 'Tips Memanggang Kue',
                'excerpt' => 'Ringkasan tips memanggang.',
                'content' => 'Isi artikel yang cukup panjang untuk memenuhi validasi minimal dua puluh karakter.',
                'image' => UploadedFile::fake()->image('article.jpg', 120, 120),
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article = Article::firstOrFail();
        Storage::disk('public')->delete($article->image);
        $this->get('/storage/'.$article->image)->assertOk();

        $this->withSession($this->adminSession())
            ->put(route('admin.profile.update'), [
                'name' => 'Manis Hari Ini',
                'about' => 'Toko kue rumahan yang memanggang kue segar setiap hari.',
                'address' => 'Jl. Melati No. 12',
                'phone' => '081234567890',
                'email' => 'halo@manis.test',
                'logo' => UploadedFile::fake()->image('logo.png', 100, 100),
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $profile = CompanyProfile::firstOrFail();
        Storage::disk('public')->delete($profile->logo);
        $this->get('/storage/'.$profile->logo)->assertOk();
    }

    public function test_storage_route_blocks_path_traversal(): void
    {
        $this->get('/storage/..%2F.env')->assertNotFound();
        $this->get('/storage/nonexistent/file.jpg')->assertNotFound();
    }
}
