<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('articles')->get();

        $query = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->latest('published_at');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(6)->withQueryString();

        return view('public.index', compact('articles', 'categories'));
    }

    public function show(string $slug)
    {
        $article = Article::with(['category', 'author', 'comments' => function ($q) {
            $q->where('is_approved', true)->latest();
        }])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $categories = Category::withCount('articles')->get();

        return view('public.show', compact('article', 'categories'));
    }

    public function storeComment(Request $request, Article $article)
    {
        $validated = $request->validate([
            'reader_name' => ['required', 'string', 'max:100'],
            'reader_email' => ['required', 'email', 'max:150'],
            'body' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        Comment::create([
            'article_id' => $article->id,
            'reader_name' => $validated['reader_name'],
            'reader_email' => $validated['reader_email'],
            'body' => $validated['body'],
            'is_approved' => true,
        ]);

        return back()->with('success', 'Komentar Anda berhasil dipublikasikan.');
    }
}
