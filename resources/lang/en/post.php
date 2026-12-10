<?php

return [
    'resource' => [
        'label' => 'Post',
        'plural_label' => 'Posts',
    ],
    'status' => [
        'draft' => 'Draft',
        'published' => 'Published',
    ],
    'sections' => [
        'content' => [
            'title' => 'Post Content',
            'description' => 'Fill in the post title, slug, excerpt, and main content.',
        ],
        'featured_image' => [
            'title' => 'Featured Image',
            'description' => 'Main image for the post.',
        ],
        'category' => [
            'title' => 'Categories',
            'description' => 'Select categories matching the post language.',
        ],
        'seo' => [
            'title' => 'SEO Meta Tags',
            'description' => 'Optimize the post for search engines by filling in relevant meta tags.',
        ],
        'info' => [
            'title' => 'Post Information',
            'description' => 'View language information and translation status.',
        ],
        'publish' => [
            'title' => 'Publish',
            'description' => 'Set publication status and publish date.',
        ],
    ],
    'fields' => [
        'title' => 'Title',
        'slug' => 'Slug',
        'post_url' => 'Post URL',
        'excerpt' => 'Excerpt',
        'featured_image' => 'Featured Image',
        'content' => 'Content',
        'categories' => 'Categories',
        'status' => 'Status',
        'published_at' => 'Published At',
        'language' => 'Language',
        'parent_id' => 'Parent Post',
        'translation_status' => 'Translation Status',
        'meta_title' => 'Meta Title',
        'meta_description' => 'Meta Description',
        'meta_keywords' => 'Meta Keywords',
        'canonical_url' => 'Canonical URL',
    ],
    'helpers' => [
        'categories' => 'Available categories automatically match the post language.',
        'meta_title' => 'Title shown in search results (max 60 characters).',
        'meta_description' => 'Description shown in search results (max 160 characters).',
        'meta_keywords' => 'Relevant keywords for this post (comma-separated).',
        'canonical_url' => 'Canonical URL for this post (optional).',
    ],
    'placeholders' => [
        'meta_keywords' => 'keyword1, keyword2, keyword3',
        'canonical_url' => 'https://example.com/post',
        'url_empty' => 'URL will appear after slug is filled',
    ],
    'translation_status' => [
        'available' => '✓ Translation available',
        'edit_secondary' => 'Edit translation',
        'missing' => 'No translation yet — use the "Translate Post" button in the header',
        'is_child' => 'Translation of primary post',
        'edit_primary' => 'Edit primary post',
    ],
    'table' => [
        'image' => 'Image',
        'title' => 'Title',
        'categories' => 'Categories',
        'slug' => 'Slug',
        'slug_copied' => 'Slug copied!',
        'language' => 'Language',
        'status' => 'Status',
        'published_at' => 'Published At',
        'author' => 'Author',
    ],
    'actions' => [
        'preview' => 'Preview',
        'translate' => 'Translate Post',
        'translate_modal_heading' => 'Translate This Post',
        'translate_modal_description' => 'Create a translation linked as a child of this post and open it for editing?',
        'back_to_parent' => 'Back to Primary Post',
    ],
    'notifications' => [
        'translated_title' => 'Success',
        'translated_body' => 'Translation created. Redirecting to edit page.',
    ],
];
