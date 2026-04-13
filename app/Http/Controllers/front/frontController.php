<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index() 
    {
        $hero = Hero::first();
        $categories = Category::orderBy('name')->get();
        $products = Product::all();
        
        return view('front.page.index', compact('hero', 'categories', 'products'));
    }

    public function about()
    {
        return view('front.page.about');
    }

    public function contact()
    {
        return view('front.page.contact');
    }

    public function contactSend(Request $request)
    {
        return back()->with('success', 'Your message has been sent. Thank you!');
    }

    public function portfolio()
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::all();
        return view('front.page.portfolio', compact('categories', 'products'));
    }

    public function portfolioDetails()
    {
        return view('front.page.portfolio-details');
    }

    public function resume()
    {
        return view('front.page.resume');
    }

    public function services()
    {
        return view('front.page.services');
    }

    public function starterPage()
    {
        return view('front.page.starter-page');
    }
}