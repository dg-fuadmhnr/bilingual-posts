<?php

return [
    'resource' => [
        'label' => 'Postingan',
        'plural_label' => 'Postingan',
    ],
    'status' => [
        'draft' => 'Draft',
        'published' => 'Published',
    ],
    'sections' => [
        'content' => [
            'title' => 'Konten Postingan',
            'description' => 'Isi judul, slug, ringkasan, dan konten utama postingan.',
        ],
        'featured_image' => [
            'title' => 'Featured Image',
            'description' => 'Gambar utama untuk postingan.',
        ],
        'category' => [
            'title' => 'Kategori',
            'description' => 'Pilih kategori yang sesuai dengan bahasa postingan.',
        ],
        'seo' => [
            'title' => 'SEO Meta Tags',
            'description' => 'Optimalkan postingan untuk mesin pencari dengan mengisi meta tags yang relevan.',
        ],
        'info' => [
            'title' => 'Informasi Postingan',
            'description' => 'Lihat informasi bahasa postingan dan status terjemahan.',
        ],
        'publish' => [
            'title' => 'Publikasi',
            'description' => 'Atur status dan waktu publikasi postingan.',
        ],
    ],
    'fields' => [
        'title' => 'Judul',
        'slug' => 'Slug',
        'post_url' => 'URL Postingan',
        'excerpt' => 'Ringkasan',
        'featured_image' => 'Featured Image',
        'content' => 'Konten',
        'categories' => 'Kategori',
        'status' => 'Status',
        'published_at' => 'Tanggal Publikasi',
        'language' => 'Bahasa',
        'parent_id' => 'Postingan Induk',
        'translation_status' => 'Status Terjemahan',
        'meta_title' => 'Meta Title',
        'meta_description' => 'Meta Description',
        'meta_keywords' => 'Meta Keywords',
        'canonical_url' => 'Canonical URL',
    ],
    'helpers' => [
        'categories' => 'Kategori yang tersedia menyesuaikan bahasa postingan.',
        'meta_title' => 'Judul yang akan muncul di hasil pencarian (maksimal 60 karakter).',
        'meta_description' => 'Deskripsi yang akan muncul di hasil pencarian (maksimal 160 karakter).',
        'meta_keywords' => 'Kata kunci yang relevan dengan postingan ini (pisahkan dengan koma).',
        'canonical_url' => 'URL kanonik untuk postingan ini (opsional).',
    ],
    'placeholders' => [
        'meta_keywords' => 'keyword1, keyword2, keyword3',
        'canonical_url' => 'https://example.com/post',
        'url_empty' => 'URL akan muncul setelah slug diisi',
    ],
    'translation_status' => [
        'available' => '✓ Terjemahan tersedia',
        'edit_secondary' => 'Edit terjemahan',
        'missing' => 'Belum ada terjemahan - Gunakan tombol "Terjemahkan Postingan Ini" di header',
        'is_child' => 'Terjemahan dari postingan induk',
        'edit_primary' => 'Edit postingan induk',
    ],
    'table' => [
        'image' => 'Gambar',
        'title' => 'Judul',
        'categories' => 'Kategori',
        'slug' => 'Slug',
        'slug_copied' => 'Slug berhasil disalin!',
        'language' => 'Bahasa',
        'status' => 'Status',
        'published_at' => 'Tanggal Publikasi',
        'author' => 'Penulis',
    ],
    'actions' => [
        'preview' => 'Preview',
        'translate' => 'Terjemahkan Postingan Ini',
        'translate_modal_heading' => 'Terjemahkan Postingan Ini',
        'translate_modal_description' => 'Apakah Anda yakin ingin membuat versi terjemahan untuk postingan ini dan langsung mengeditnya?',
        'back_to_parent' => 'Kembali ke Postingan Induk',
    ],
    'notifications' => [
        'translated_title' => 'Berhasil',
        'translated_body' => 'Terjemahan berhasil dibuat. Anda akan diarahkan ke halaman edit.',
    ],
];
