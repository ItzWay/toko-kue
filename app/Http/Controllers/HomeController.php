<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        return view('public.home', [
            'profile' => CompanyProfile::first(),
            'products' => Product::where('is_available', true)->latest()->get(),
            'articles' => Article::latest()->take(3)->get(),
            'galleries' => Gallery::latest()->take(8)->get(),
        ]);
    }

    public function product(Product $product)
    {
        return view('public.product', [
            'profile' => CompanyProfile::first(),
            'product' => $product,
        ]);
    }

    public function article(string $slug)
    {
        return view('public.article', [
            'profile' => CompanyProfile::first(),
            'article' => Article::where('slug', $slug)->firstOrFail(),
        ]);
    }
}
