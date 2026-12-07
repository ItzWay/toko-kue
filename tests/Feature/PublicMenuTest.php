<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_clickable_menu_cards_and_image_skeletons(): void
    {
        CompanyProfile::create([
            'name' => 'Manis Hari Ini Bakery',
            'tagline' => 'Kue segar setiap pagi.',
            'about' => 'Toko kue rumahan.',
            'address' => 'Jl. Melati No. 12',
            'phone' => '0812-3456-7890',
            'email' => 'halo@manishariini.test',
        ]);

        $product = Product::create([
            'name' => 'Cheesecake Blueberry',
            'category' => 'Cake',
            'description' => 'Cheesecake panggang lembut.',
            'price' => 38000,
            'image' => 'products/cheesecake.jpg',
            'is_available' => true,
        ]);

        $gallery = Gallery::create([
            'title' => 'Etalase Kue',
            'image' => 'galleries/etalase.jpg',
        ]);

        $article = Article::create([
            'title' => 'Tips Menyimpan Kue',
            'slug' => 'tips-menyimpan-kue',
            'excerpt' => 'Ringkasan tips menyimpan kue.',
            'content' => 'Isi artikel yang panjang untuk pengujian tampilan.',
            'image' => 'articles/tips.jpg',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(route('product.show', $product), false);
        $response->assertSee(route('article.show', $article->slug), false);
        $response->assertSee('skeleton-box', false);
        $response->assertSee('skeleton-img', false);
        $response->assertSee($product->name);
        $response->assertSee($gallery->title);
    }

    public function test_product_detail_page_displays_product_information_with_skeleton_image(): void
    {
        CompanyProfile::create([
            'name' => 'Manis Hari Ini Bakery',
            'about' => 'Toko kue rumahan.',
            'phone' => '0812-3456-7890',
            'address' => 'Jl. Melati No. 12',
            'email' => 'halo@manishariini.test',
        ]);

        $product = Product::create([
            'name' => 'Brownies Cokelat Fudgy',
            'category' => 'Brownies',
            'description' => "Brownies cokelat Belgia.\n\nDengan topping almond panggang.",
            'price' => 55000,
            'image' => 'products/brownies.jpg',
            'is_available' => true,
        ]);

        $response = $this->get(route('product.show', $product));

        $response->assertOk();
        $response->assertSee('Brownies Cokelat Fudgy');
        $response->assertSee('Brownies');
        $response->assertSee('Rp 55.000');
        $response->assertSee('Tersedia');
        $response->assertSee('Dengan topping almond panggang.');
        $response->assertSee('skeleton-box', false);
        $response->assertSee('0812-3456-7890');
    }

    public function test_missing_product_returns_not_found(): void
    {
        $this->get('/menu/99999')->assertNotFound();
    }
}
