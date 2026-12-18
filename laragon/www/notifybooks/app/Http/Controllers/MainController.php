<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Media;
use App\Models\Category;
use App\Models\Book;
use App\Models\Author;

class MainController extends Controller
{
    public function index() {
        $sliders = Media::where(['status' => 'ACTIVE', 'media_type' => 'slider'])->get();
        $upcoming_books = Book::where('status', 'UPCOMING')->limit(5)->get();
        $downloaded_books = Book::with('author', 'category')->orderBy('downloaded', 'DESC')->get();
        $recommended_books = Book::where('recommended', '1')->get();
        $books = Book::with('author')->where('status', 'ACTIVE')->paginate(10);
        $categories = Category::where('status', 'ACTIVE')->get();
        $author_feature = Author::where(['status' => 'ACTIVE', 'author_feature' => 'yes'])->inRandomOrder()->first();
        $galleries = Media::where(['status' => 'ACTIVE', 'media_type' => 'gallery'])->limit('6')->get();
        return view('index', compact('sliders', 'upcoming_books', 'downloaded_books', 'recommended_books', 'books', 'categories', 'author_feature', 'galleries'));
    }

    public function about() {
        $teams = Team::where('status', 'ACTIVE')->limit(5)->get();
        return view('about', compact('teams'));
    }

    public function gallery() {
        $galleries = Media::where(['status' => 'ACTIVE', 'media_type' => 'gallery'])->paginate(8);
        return view('gallery', compact('galleries'));
    }

    public function author() {
        $searchTerm = request()->get('letter');
        $authors = Author::where('title', 'LIKE', "$searchTerm%")->paginate(10);
        $author_features = Author::where(['status' => 'ACTIVE', 'author_feature' => 'yes'])->limit(5)->get();
        $downloaded_books = Book::orderby('downloaded',  'DESC')->limit(5)->get();
        return view('author', compact('authors', 'author_features', 'downloaded_books'));
    }

    public function author_detail($slug) {
        $author = Author::where('slug', $slug)->first();
        return view('author_detail', compact('author'));
    }

    public function contact() {
        return view('contact');
    }


    public function category($slug) {
        $category = Category::where('slug', $slug)->first();
        $books = Book::where('category_id', $category->id)->get();
        $categories = Category::where('status', 'ACTIVE')->get();
        return view('category', compact('books', 'categories'));
    }

    public function book($slug) {
        $book = Book::where('slug', $slug)->first();
        return view('book', compact('book'));
    }
}
