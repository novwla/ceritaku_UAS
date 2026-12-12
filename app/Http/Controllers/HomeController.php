<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        $latestBooks = Book::with('category')->latest()->take(6)->get();

        return view('user.beranda', compact('latestBooks', 'categories'));
    }

    public function katalog(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $books = Book::with('category')
            ->when($request->q, function ($query, $cari) {
                $query->where('title', 'like', "%{$cari}%")
                      ->orWhere('author', 'like', "%{$cari}%");
            })
            ->when($request->category_id, function ($query, $catId) {
                $query->where('category_id', $catId);
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('user.katalog', compact('books', 'categories'));
    }
}