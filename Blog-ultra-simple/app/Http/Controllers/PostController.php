<?php

namespace App\Http\Controllers;

use App\Data\PostData;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Affiche la liste des articles
     */
    public function index()
    {
        $posts = PostData::getAllPosts();

        // Tri par date de création (du plus récent au plus ancien)
        usort($posts, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        return view('posts.index', compact('posts'));
    }

    /**
     * Affiche un article spécifique
     */
    public function show(Request $request, $slug)
    {
        // Validation du paramètre slug
        $request->validate([
            'slug' => 'required|string|min:3|max:100',
        ]);

        $post = PostData::getPostBySlug($slug);

        if (!$post) {
            abort(404, 'Article non trouvé');
        }

        $recentPosts = PostData::getRecentPosts(3);

        return view('posts.show', compact('post', 'recentPosts'));
    }
}
