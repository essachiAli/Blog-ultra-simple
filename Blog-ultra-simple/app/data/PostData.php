<?php

namespace App\Data;

class PostData
{
    public static function getAllPosts()
    {
        return [
            [
                'id' => 1,
                'slug' => 'premier-article',
                'title' => 'Premier article',
                'content' => 'Ceci est le contenu de mon premier article de blog. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
                'author' => 'Jean Dupont',
                'created_at' => '2023-10-01',
                'excerpt' => 'Découvrez notre premier article passionnant...'
            ],
            [
                'id' => 2,
                'slug' => 'introduction-a-laravel',
                'title' => 'Introduction à Laravel',
                'content' => 'Laravel est un framework PHP élégant qui simplifie le développement web. Avec sa syntaxe expressive et ses outils puissants, il permet de créer des applications robustes rapidement.',
                'author' => 'Marie Martin',
                'created_at' => '2023-10-05',
                'excerpt' => 'Apprenez les bases du framework Laravel...'
            ],
            [
                'id' => 3,
                'slug' => 'tailwind-css-pour-les-debutants',
                'title' => 'Tailwind CSS pour les débutants',
                'content' => 'Tailwind CSS est un framework CSS utilitaire qui permet de construire des interfaces utilisateur modernes directement dans votre HTML. Contrairement aux frameworks traditionnels, Tailwind ne propose pas de composants prédéfinis mais des classes utilitaires.',
                'author' => 'Pierre Lefevre',
                'created_at' => '2023-10-10',
                'excerpt' => 'Maîtrisez Tailwind CSS pour vos projets web...'
            ],
            [
                'id' => 4,
                'slug' => 'le-developpement-web-en-2023',
                'title' => 'Le développement web en 2023',
                'content' => 'Le paysage du développement web évolue rapidement. Les nouvelles technologies comme React, Vue.js, et les frameworks fullstack comme Next.js et Nuxt.js changent la façon dont nous construisons des applications web.',
                'author' => 'Sophie Bernard',
                'created_at' => '2023-10-15',
                'excerpt' => 'Tour d\'horizon des tendances du développement web...'
            ],
            [
                'id' => 5,
                'slug' => 'conseils-pour-optimiser-son-code',
                'title' => 'Conseils pour optimiser son code',
                'content' => 'L\'optimisation du code est essentielle pour maintenir des applications performantes et évolutives. Cela inclut des pratiques comme le refactoring, les tests unitaires, et l\'utilisation de design patterns appropriés.',
                'author' => 'Thomas Moreau',
                'created_at' => '2023-10-20',
                'excerpt' => 'Améliorez la qualité et la performance de votre code...'
            ]
        ];
    }

    public static function getPostBySlug($slug)
    {
        $posts = self::getAllPosts();

        foreach ($posts as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    public static function getRecentPosts($limit = 3)
    {
        $posts = self::getAllPosts();
        usort($posts, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        return array_slice($posts, 0, $limit);
    }
}
