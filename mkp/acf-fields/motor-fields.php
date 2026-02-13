<?php
add_action('acf/init', function() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    function generate_color_fields($prefix, $count = 12) {
        $fields = [];
        for ($i = 1; $i <= $count; $i++) {
            $fields[] = [
                'key' => "{$prefix}_{$i}_name",
                'label' => "Nama Warna {$i}",
                'name' => "warna_{$i}_nama",
                'type' => 'text'
            ];
            $fields[] = [
                'key' => "{$prefix}_{$i}_image",
                'label' => "Gambar Warna {$i}",
                'name' => "warna_{$i}_gambar",
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all'
            ];
        }
        return $fields;
    }

    function generate_type_fields($prefix, $count = 12) {
        $fields = [];
        for ($i = 1; $i <= $count; $i++) {
            $fields[] = [
                'key' => "{$prefix}_{$i}_name",
                'label' => "Nama Tipe {$i}",
                'name' => "tipe_{$i}_nama",
                'type' => 'text'
            ];
            $fields[] = [
                'key' => "{$prefix}_{$i}_image",
                'label' => "Gambar Tipe {$i}",
                'name' => "tipe_{$i}_gambar",
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all'
            ];
        }
        return $fields;
    }

    function generate_spec_fields($prefix, $defaults = []) {
        $fields = [];
        for ($i = 1; $i <= 7; $i++) {
            $label_default = $defaults["label_{$i}"] ?? '';
            $value_default = $defaults["value_{$i}"] ?? '';
            
            $fields[] = [
                'key' => "field_{$prefix}_{$i}_label",
                'label' => "Label {$i}",
                'name' => "label_{$i}",
                'type' => 'text',
                'default_value' => $label_default
            ];
            $fields[] = [
                'key' => "field_{$prefix}_{$i}_value",
                'label' => "Nilai {$i}",
                'name' => "value_{$i}",
                'type' => 'text',
                'default_value' => $value_default
            ];
        }
        return $fields;
    }

    acf_add_local_field_group([
        'key' => 'group_motor_details',
        'title' => 'Motor Details',
        'fields' => [
            [
                'key' => 'field_harga_bintaro',
                'label' => 'Harga Mekar Bintaro',
                'name' => 'harga_bintaro',
                'type' => 'number',
                'instructions' => 'Masukkan harga motor untuk cabang Bintaro (dalam Rupiah)',
                'required' => 0,
                'default_value' => 0,
                'min' => 0,
                'step' => 1000,
                'prepend' => 'Rp ',
                'placeholder' => 'Contoh: 25000000'
            ],
            [
                'key' => 'field_harga_flagship',
                'label' => 'Harga Mekar Flagship',
                'name' => 'harga_flagship',
                'type' => 'number',
                'instructions' => 'Masukkan harga motor untuk cabang Flagship (dalam Rupiah)',
                'required' => 0,
                'default_value' => 0,
                'min' => 0,
                'step' => 1000,
                'prepend' => 'Rp ',
                'placeholder' => 'Contoh: 25000000'
            ],
            [
                'key' => 'field_harga_bogor',
                'label' => 'Harga Mekar Bogor',
                'name' => 'harga_bogor',
                'type' => 'number',
                'instructions' => 'Masukkan harga motor untuk cabang Bogor (dalam Rupiah)',
                'required' => 0,
                'default_value' => 0,
                'min' => 0,
                'step' => 1000,
                'prepend' => 'Rp ',
                'placeholder' => 'Contoh: 25000000'
            ],
            [
                'key' => 'field_harga_cibinong',
                'label' => 'Harga Mekar Cibinong',
                'name' => 'harga_cibinong',
                'type' => 'number',
                'instructions' => 'Masukkan harga motor untuk cabang Cibinong (dalam Rupiah)',
                'required' => 0,
                'default_value' => 0,
                'min' => 0,
                'step' => 1000,
                'prepend' => 'Rp ',
                'placeholder' => 'Contoh: 25000000'
            ],
            [
                'key' => 'group_motor_colors',
                'label' => 'Pilihan Warna Motor',
                'name' => 'pilihan_warna_motor',
                'type' => 'group',
                'sub_fields' => generate_color_fields('field_color', 12)
            ],
            [
                'key' => 'group_motor_tipe',
                'label' => 'Pilihan tipe Motor',
                'name' => 'pilihan_tipe_motor',
                'type' => 'group',
                'sub_fields' => generate_type_fields('field_tipe', 12)
            ],
            [
                'key' => 'group_motor_specification',
                'label' => 'Spesifikasi Motor',
                'name' => 'spesifikasi',
                'type' => 'group',
                'instructions' => 'ubah label jika tidak sesuai :D',
                'sub_fields' => [
                    [
                        'key' => 'group_mesin',
                        'label' => 'Mesin',
                        'name' => 'mesin',
                        'type' => 'group',
                        'sub_fields' => generate_spec_fields('mesin', [
                            'label_1' => 'Tipe Mesin',
                            'label_2' => 'Jumlah/ Posisi Silinder',
                            'label_3' => 'Diameter x Langkah',
                            'label_4' => 'Volume Silinder',
                            'label_5' => 'Perbandingan Kompresi',
                            'label_6' => 'Tipe Mesin',
                            'label_7' => 'Jumlah/ Posisi Silinder',
                        ])
                    ],
                    [
                        'key' => 'group_rangka',
                        'label' => 'Rangka',
                        'name' => 'rangka',
                        'type' => 'group',
                        'sub_fields' => generate_spec_fields('rangka', [
                            'label_1' => 'Tipe Rangka',
                            'label_2' => 'Suspensi Depan',
                            'label_3' => 'Suspensi Belakang',
                            'label_4' => 'Rem Depan',
                            'label_5' => 'Rem Belakang',
                        ])
                    ],
                    [
                        'key' => 'group_dimensi',
                        'label' => 'Dimensi',
                        'name' => 'dimensi',
                        'type' => 'group',
                        'sub_fields' => generate_spec_fields('dimensi', [
                            'label_1' => 'Panjang x Lebar x Tinggi',
                            'label_2' => 'Jarak Sumbu Roda',
                            'label_3' => 'Jarak Terendah ke Tanah',
                            'label_4' => '150 mm',
                            'label_5' => '110 kg'
                        ])
                    ],
                    [
                        'key' => 'group_kelistrikan',
                        'label' => 'Kelistrikan',
                        'name' => 'kelistrikan',
                        'type' => 'group',
                        'sub_fields' => generate_spec_fields('kelistrikan', [
                            'label_1' => 'Tipe Busi',
                            'label_2' => 'Kapasitas Aki',
                            'label_3' => 'Sistem Pengapian',
                            'label_4' => 'Lampu Utama',
                            'label_5' => 'Lampu Belakang',
                        ])
                    ]
                ]
            ],
            [
                'key' => 'field_motor_gallery',
                'label' => 'Galeri Motor',
                'name' => 'galeri_motor',
                'type' => 'gallery',
                'instructions' => 'Upload gambar-gambar motor.',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'insert' => 'append',
                'library' => 'all'
            ]
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'motor'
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

add_action('admin_footer', function() {
    global $post;
    if ($post && $post->post_type === 'motor') {
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof acf !== 'undefined') {
                acf.add_action('ready', function() {
                    const warnaGroup = document.querySelector('[data-key="group_motor_colors"]');
                    const tipeGroup = document.querySelector('[data-key="group_motor_tipe"]');
                    const taxonomyContainer = document.querySelector('div[id^="taxonomy-kategori_produk"]');

                    if (!warnaGroup || !tipeGroup || !taxonomyContainer) {
                        console.warn('ACF group or taxonomy container not found.');
                        return;
                    }

                    const ID_STANDARD_BIKE = '4';
                    const ID_SPECIAL_CUSTOM = '5';
                    const ID_SPECIAL_PACKAGE = '6';

                    function updateVisibility() {
                        const checkedBoxes = taxonomyContainer.querySelectorAll('input[type="checkbox"]:checked');
                        const selectedIDs = Array.from(checkedBoxes).map(cb => cb.value);

                        console.log('Selected term IDs:', selectedIDs);

                        // hide dulu ye
                        warnaGroup.style.display = 'none';
                        tipeGroup.style.display = 'none';

                        // tampilin dah
                        if (selectedIDs.includes(ID_STANDARD_BIKE)) {
                            warnaGroup.style.display = 'block';
                        }
                        if (selectedIDs.includes(ID_SPECIAL_CUSTOM) || selectedIDs.includes(ID_SPECIAL_PACKAGE)) {
                            tipeGroup.style.display = 'block';
                        }
                    }

                    updateVisibility();

                    taxonomyContainer.addEventListener('change', updateVisibility);
                });
            }
        });
        </script>
        <?php
    }
});