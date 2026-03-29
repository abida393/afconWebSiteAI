<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\News::orderBy('published_at', 'desc');
        
        // Filter by category if provided
        if ($request->has('category') && $request->category !== 'All News') {
            $query->where('category', $request->category);
        }

        $news = $query->get();
        
        // Get all unique categories
        $categories = \App\Models\News::distinct()->pluck('category')->filter()->values();
        
        // Separate featured news (latest one) from the grid
        // If filtering, we might still want to show the filtered news in grid, 
        // but maybe keep the global latest as feature? 
        // Or if filtering, the feature should also be from that category?
        // Let's assume Feature is always the latest GLOBAL news unless filtered.
        // If filtered, Feature is the latest of that category.
        
        $featuredNews = $news->shift();
        
        return view('news', compact('news', 'featuredNews', 'categories'));
    }
}
