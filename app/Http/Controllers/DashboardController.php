<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\WordpressSite;
use App\Models\Article;
use App\Models\ArticlePublish;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        $userId = auth()->id();
        
        $totalWebsites = WordpressSite::where('user_id', $userId)->count();
        $totalArticles = Article::where('user_id', $userId)->count();
        
        // Since we haven't defined Eloquent relations fully, we use simple joins
        $successfulPublishes = ArticlePublish::join('articles', 'articles.id', '=', 'article_publishes.article_id')
            ->where('articles.user_id', $userId)
            ->where('article_publishes.status', 'success')
            ->count();
            
        $failedPublishes = ArticlePublish::join('articles', 'articles.id', '=', 'article_publishes.article_id')
            ->where('articles.user_id', $userId)
            ->where('article_publishes.status', 'failed')
            ->count();

        $recentWebsites = WordpressSite::where('user_id', $userId)->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalWebsites', 
            'totalArticles', 
            'successfulPublishes', 
            'failedPublishes',
            'recentWebsites'
        ));
    }
}
