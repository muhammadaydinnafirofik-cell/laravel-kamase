<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        return Article::with(['author', 'category', 'tags'])->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:10|max:255',
            'content' => 'required|string|min:50', 
            'category_id' => 'required|exists:categories,id',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id'
        ]);

        $article = Article::create([
            'title' => $validated['title'],
            'slug' => \Str::slug($validated['title']),
            'content' => $validated['content'],
            'author_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'status' => 'draft'
        ]);

        if (isset($validated['tags'])) {
            $article->tags()->attach($validated['tags']);
        }

        return response()->json($article->load(['author', 'category', 'tags']), 201);
    }

    public function show(Article $article)
    {
        return $article->load(['author', 'category', 'tags', 'reviews.reviewer']);
    }

    public function update(Request $request, Article $article)
    {
        // Authorization logic akan ditambah nanti
        $validated = $request->validate([
            'title' => 'sometimes|string|min:10|max:255',
            'content' => 'sometimes|string|min:50',
            'category_id' => 'sometimes|exists:categories,id',
            'tags' => 'sometimes|array',
            'tags.*' => 'exists:tags,id'
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = \Str::slug($validated['title']);
        }

        $article->update($validated);

        if (isset($validated['tags'])) {
            $article->tags()->sync($validated['tags']);
        }

        return $article->load(['author', 'category', 'tags']);
    }

    public function destroy(Article $article)
    {
        // Authorization logic akan ditambah nanti
        $article->delete();
        return response()->json(null, 204);
    }
}