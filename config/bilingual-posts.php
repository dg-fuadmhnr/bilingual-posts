<?php

return [
    'model' => \DgFuadmhnr\BilingualPosts\Models\Post::class,

    'table_name' => 'posts',

    'pivot_table_name' => 'category_post',

    'media_disk' => 'public',

    'media_directory' => 'posts',

    'url_prefix' => 'blog',

    'preview_routes' => [
        'default' => null,
        'secondary' => null,
    ],

    'navigation' => [
        'group' => 'Content',
        'sort' => 3,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
];
