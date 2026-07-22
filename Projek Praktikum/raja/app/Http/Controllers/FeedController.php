<?php

namespace App\Http\Controllers;

use App\Models\Feed;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function index(Request $request)
    {
        $feeds = Feed::query();

        // Filter berdasarkan pencarian judul
        $feeds->when($request->filled('search'), function ($query) use ($request) {
            return $query->where('title', 'like', "%{$request->input('search')}%");
        });
        
        // Filter berdasarkan jumlah like
        // Pastikan nama kolom 'likefeed' sesuai dengan database Anda
        $feeds->when($request->filled('min_like'), function ($query) use ($request) {   
            return $query->where('likefeed', '>=', $request->input('min_like'));
        });
        
        $feeds = $feeds->latest()->paginate(10)->withQueryString();

        return view('feeds.index', compact('feeds'));
    }
    
}