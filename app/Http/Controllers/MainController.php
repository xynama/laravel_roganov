<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class MainController extends Controller
{
    public function index(){
        $legacyArticles = json_decode(file_get_contents(public_path('articles.json')));
        $dbArticles = Article::latest()->take(5)->get();

        return view('main.article', [
            'articles' => $legacyArticles,
            'dbArticles' => $dbArticles,
        ]);
    }

    public function show($img){
        return view('main.galery', ['img'=>$img]);
    }
}
