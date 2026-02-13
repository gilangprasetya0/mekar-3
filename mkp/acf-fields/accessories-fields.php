<?php
add_action('acf/init', function() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_accessories_details',
        'title' => 'Accessories Details',
        'fields' => [
            // Harga
            [
                'key' => 'field_harga_accessories',
                'label' => 'Harga Accessories',
                'name' => 'harga',
                'type' => 'number',
                'instructions' => 'Masukkan harga accessories (dalam Rupiah). Contoh: 48500 untuk Rp48.500',
                'required' => 1,
                'default_value' => 0,
                'min' => 0,
                'step' => 1,
                'prepend' => 'Rp ',
                'placeholder' => 'Contoh: 48500'
            ],

            // Foto 1 (Utama - wajib)
            [
                'key' => 'field_foto_1',
                'label' => 'Foto 1 (Utama)',
                'name' => 'foto_1',
                'type' => 'image',
                'instructions' => 'Foto utama produk (wajib diisi)',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
                'required' => 1
            ],

            // Foto 2
            [
                'key' => 'field_foto_2',
                'label' => 'Foto 2',
                'name' => 'foto_2',
                'type' => 'image',
                'instructions' => 'Foto tambahan (opsional)',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
                'required' => 0
            ],

            // Foto 3
            [
                'key' => 'field_foto_3',
                'label' => 'Foto 3',
                'name' => 'foto_3',
                'type' => 'image',
                'instructions' => 'Foto tambahan (opsional)',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
                'required' => 0
            ],

            [
                'key' => 'field_foto_4',
                'label' => 'Foto 4',
                'name' => 'foto_4',
                'type' => 'image',
                'instructions' => 'Foto tambahan (opsional)',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
                'required' => 0
            ],

            [
                'key' => 'field_accessories_deskripsi',
                'label' => 'Deskripsi Accessories',
                'name' => 'deskripsi_accessories',
                'type' => 'wysiwyg',
                'instructions' => 'Masukkan deskripsi lengkap accessories',
                'default_value' => '',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 1,
                'delay' => 0
            ]
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'accessories'
                ]
            ]
        ],
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true
    ]);
});