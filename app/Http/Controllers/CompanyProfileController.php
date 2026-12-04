<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\CompanyProfile;
use App\Models\Article;

class CompanyProfileController extends Controller
{
    private function getCompanyProfile(): ?CompanyProfile
    {
        if (!Schema::hasTable('company_profiles')) {
            return null;
        }

        return CompanyProfile::first();
    }

    private function getPublishedArticles(int $limit = 6)
    {
        if (!Schema::hasTable('articles')) {
            return collect();
        }

        return Article::where('status', 'Published')
            ->latest('published_at')
            ->latest('id')
            ->take($limit)
            ->get();
    }

    // 1. Halaman Home (3 produk teratas, profil perusahaan, & artikel terbaru)
    public function home()
    {
        $topProducts = Product::take(3)->get();
        $profile = $this->getCompanyProfile();
        $articles = $this->getPublishedArticles(3);

        return view('home', compact('topProducts', 'profile', 'articles'));
    }

    // 2. Halaman About Us
    public function about()
    {
        $profile = $this->getCompanyProfile();

        return view('about', compact('profile'));
    }

    // 3. Halaman Products (semua produk & profil perusahaan)
    public function products()
    {
        $products = Product::all();
        $profile = $this->getCompanyProfile();

        return view('products', compact('products', 'profile'));
    }

    // 4. Halaman Contact Us
    public function contact()
    {
        $profile = $this->getCompanyProfile();

        return view('contact', compact('profile'));
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        return back()->with('success', 'Terima kasih! Pesan Anda berhasil dikirim.');
    }

    // 5. Halaman Developer Profile
    public function developer()
    {
        $developer = [
            'name' => 'Muhammad Ridho Cahyo Sudianto',
            'nim' => '251011700451',
            'prodi' => 'Sistem Informasi',
            'university' => 'Universitas Pamulang',
            'role' => 'Web Developer / Student Project Creator',
            'photo' => asset('img/pp.jpg'),
        ];

        $profile = $this->getCompanyProfile();

        return view('developer', compact('developer', 'profile'));
    }
}