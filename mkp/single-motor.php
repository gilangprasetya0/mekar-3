<?php get_template_part('layouts/header'); ?>

<div id="primary" class="content-area bg-gradient-to-br from-gray-50 to-white min-h-screen">
    <!-- Hero Banner -->
    <div class="bg-gradient-to-r from-gray-900 via-blue-900 to-gray-900 text-white py-12 px-4 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-transparent via-white/5 to-transparent"></div>
        <div class="container mx-auto relative z-10">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-1 h-8 bg-gradient-to-b from-transparent via-white to-transparent"></div>
                        <h1 class="text-3xl md:text-4xl font-light tracking-wide">Motor Collection</h1>
                    </div>
                    <p class="text-gray-300 mt-2 text-sm tracking-widest uppercase">Discover Your Perfect Ride</p>
                </div>
                <div class="hidden md:flex items-center space-x-4">
                    <!-- <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-sm font-light tracking-wide">Official Dealer</span>
                    </div>
                    <div class="h-8 w-px bg-gray-600"></div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span class="text-sm font-light tracking-wide">Premium Quality</span>
                    </div> -->
                </div>
            </div>
        </div>
    </div>

    <main id="main" class="site-main">

        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <div class="container mx-auto px-4 py-8 md:py-16">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 items-start">
                        
                        <!-- Kolom kiri: preview warna + galeri + spesifikasi -->
                        <div class="space-y-6 md:space-y-8">
                            <!-- Premium Image Preview -->
                            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100 relative">
                                <div class="absolute top-6 left-6 z-10">
                                    <div>
                                    </div>
                                </div>
                                <div id="color-image-preview" class="aspect-square relative group bg-gradient-to-br from-gray-50 via-white to-gray-100">
                                <?php 
                                $colors = get_field('pilihan_warna_motor');
                                $first_image_url = '';
                                $color_map = array();
                                if ($colors) {
                                    for ($i = 1; $i <= 12; $i++) {
                                        $name = isset($colors["warna_{$i}_nama"]) ? $colors["warna_{$i}_nama"] : '';
                                        $image = isset($colors["warna_{$i}_gambar"]) ? $colors["warna_{$i}_gambar"] : '';
                                        if ($name && $image) {
                                            $img_url = $image['url'];
                                            if (!$first_image_url) {
                                                $first_image_url = $img_url;
                                            }
                                            $color_map[$name] = $img_url;
                                        }
                                    }
                                }

                                // === Tambah: Ambil data tipe (tanpa mengganti $color_map) ===
                                $tipes = get_field('pilihan_tipe_motor');
                                $tipe_map = array();
                                if ($tipes) {
                                    for ($i = 1; $i <= 12; $i++) {
                                        $name = isset($tipes["tipe_{$i}_nama"]) ? $tipes["tipe_{$i}_nama"] : '';
                                        $image = isset($tipes["tipe_{$i}_gambar"]) ? $tipes["tipe_{$i}_gambar"] : '';
                                        if ($name && $image) {
                                            $img_url = $image['url'];
                                            if (!$first_image_url) {
                                                $first_image_url = $img_url;
                                            }
                                            $tipe_map[$name] = $img_url;
                                        }
                                    }
                                }

                                // === Tentukan kategori ===
                                $post_terms = wp_get_post_terms(get_the_ID(), 'kategori_produk', ['fields' => 'slugs']);
                                $is_standard = in_array('standard-bike', $post_terms);
                                $is_special = in_array('special-custom', $post_terms) || in_array('special-package', $post_terms);

                                // === Tampilkan preview pertama (dari warna atau tipe) ===
                                if ($first_image_url) { ?>
                                    <div class="relative w-full h-full overflow-hidden">
                                        <img src="<?php echo esc_url($first_image_url); ?>" alt="Preview motor" class="w-full h-full object-cover transition-all duration-1000 group-hover:scale-105">
                                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                                        <div class="absolute bottom-6 right-6 bg-white/95 backdrop-blur-md px-4 py-3 rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-700 transform translate-y-2 group-hover:translate-y-0 shadow-2xl border border-gray-100">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                                <span class="text-sm font-light text-gray-800 tracking-wide">Premium Selection</span>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                </div>
                            </div>

                            <?php $gallery = get_field('galeri_motor'); ?>
                            <?php if ($gallery) { ?>
                                <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
                                    <div class="flex items-center justify-between mb-8">
                                        <h3 class="text-2xl font-light text-gray-900 tracking-wide">Gallery Collection</h3>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-8 h-px bg-gradient-to-r from-transparent via-gray-400 to-transparent"></div>
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="motor-gallery grid grid-cols-3 gap-6">
                                        <?php foreach ($gallery as $image) { ?>
                                            <div class="relative group overflow-hidden rounded-2xl border border-gray-100 hover:border-gray-300 transition-all duration-500 shadow-sm hover:shadow-xl">
                                                <a href="<?php echo esc_url($image['url']); ?>" class="block">
                                                    <img src="<?php echo esc_url($image['sizes']['thumbnail']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="w-full h-28 object-cover transition-all duration-700 group-hover:scale-105 group-hover:brightness-105" />
                                                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                                    <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-md w-7 h-7 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 transform scale-90 group-hover:scale-100 shadow-lg">
                                                        <svg class="w-3.5 h-3.5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        </svg>
                                                    </div>
                                                </a>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>

                            <!-- Spesifikasi Section -->
                            <?php 
                            $specs = get_field('spesifikasi');
                            if ($specs) { ?>
                                <div class="specifications bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                                    <div class="bg-gradient-to-r from-gray-800 to-gray-900 p-6 relative overflow-hidden">
                                        <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -mr-12 -mt-12"></div>
                                        <h3 class="text-2xl font-light text-white flex items-center relative z-10 tracking-wide">
                                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            Spesifikasi
                                        </h3>
                                    </div>

                                    <!-- Premium Tab Navigation -->
                                    <div class="bg-gray-50 border-b border-gray-200">
                                        <ul class="flex flex-wrap" id="spec-tabs">
                                            <li class="px-6 py-4 cursor-pointer font-light text-gray-700 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-800 transition-all duration-300 active bg-white border-gray-800 text-gray-900" data-tab="mesin">
                                                <span class="flex items-center">
                                                    <span class="w-2 h-2 bg-gray-800 rounded-full mr-2"></span>
                                                    <span class="tracking-wide">Mesin</span>
                                                </span>
                                            </li>
                                            <li class="px-6 py-4 cursor-pointer font-light text-gray-700 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-800 transition-all duration-300" data-tab="rangka">
                                                <span class="flex items-center">
                                                    <span class="w-2 h-2 bg-gray-400 rounded-full mr-2"></span>
                                                    <span class="tracking-wide">Rangka</span>
                                                </span>
                                            </li>
                                            <li class="px-6 py-4 cursor-pointer font-light text-gray-700 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-800 transition-all duration-300" data-tab="dimensi">
                                                <span class="flex items-center">
                                                    <span class="w-2 h-2 bg-gray-400 rounded-full mr-2"></span>
                                                    <span class="tracking-wide">Dimensi</span>
                                                </span>
                                            </li>
                                            <li class="px-6 py-4 cursor-pointer font-light text-gray-700 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-800 transition-all duration-300" data-tab="kelistrikan">
                                                <span class="flex items-center">
                                                    <span class="w-2 h-2 bg-gray-400 rounded-full mr-2"></span>
                                                    <span class="tracking-wide">Kelistrikan</span>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>

                                    <!-- Tab Content -->
                                    <div class="bg-white">
                                        <!-- Mesin -->
                                        <div id="tab-mesin" class="p-6">
                                            <div class="space-y-3">
                                                <?php for ($i = 1; $i <= 5; $i++) {
                                                    $label = isset($specs['mesin']['label_' . $i]) ? $specs['mesin']['label_' . $i] : '';
                                                    $value = isset($specs['mesin']['value_' . $i]) ? $specs['mesin']['value_' . $i] : '';
                                                    if ($label && $value) { ?>
                                                        <div class="flex justify-between items-center py-3 border-b border-gray-100 hover:bg-gray-50 px-4 rounded-lg transition-all duration-300">
                                                            <span class="font-light text-gray-700 flex items-center text-sm">
                                                                <span class="w-1.5 h-1.5 bg-gray-800 rounded-full mr-3"></span>
                                                                <?php echo esc_html($label); ?>
                                                            </span>
                                                            <span class="text-gray-900 font-medium text-sm"><?php echo esc_html($value); ?></span>
                                                        </div>
                                                    <?php }
                                                } ?>
                                            </div>
                                        </div>

                                        <!-- Rangka -->
                                        <div id="tab-rangka" class="p-6 hidden">
                                            <div class="space-y-3">
                                                <?php for ($i = 1; $i <= 5; $i++) {
                                                    $label = isset($specs['rangka']['label_' . $i]) ? $specs['rangka']['label_' . $i] : '';
                                                    $value = isset($specs['rangka']['value_' . $i]) ? $specs['rangka']['value_' . $i] : '';
                                                    if ($label && $value) { ?>
                                                        <div class="flex justify-between items-center py-3 border-b border-gray-100 hover:bg-gray-50 px-4 rounded-lg transition-all duration-300">
                                                            <span class="font-light text-gray-700 flex items-center text-sm">
                                                                <span class="w-1.5 h-1.5 bg-gray-800 rounded-full mr-3"></span>
                                                                <?php echo esc_html($label); ?>
                                                            </span>
                                                            <span class="text-gray-900 font-medium text-sm"><?php echo esc_html($value); ?></span>
                                                        </div>
                                                    <?php }
                                                } ?>
                                            </div>
                                        </div>

                                        <!-- Dimensi -->
                                        <div id="tab-dimensi" class="p-6 hidden">
                                            <div class="space-y-3">
                                                <?php for ($i = 1; $i <= 5; $i++) {
                                                    $label = isset($specs['dimensi']['label_' . $i]) ? $specs['dimensi']['label_' . $i] : '';
                                                    $value = isset($specs['dimensi']['value_' . $i]) ? $specs['dimensi']['value_' . $i] : '';
                                                    if ($label && $value) { ?>
                                                        <div class="flex justify-between items-center py-3 border-b border-gray-100 hover:bg-gray-50 px-4 rounded-lg transition-all duration-300">
                                                            <span class="font-light text-gray-700 flex items-center text-sm">
                                                                <span class="w-1.5 h-1.5 bg-gray-800 rounded-full mr-3"></span>
                                                                <?php echo esc_html($label); ?>
                                                            </span>
                                                            <span class="text-gray-900 font-medium text-sm"><?php echo esc_html($value); ?></span>
                                                        </div>
                                                    <?php }
                                                } ?>
                                            </div>
                                        </div>

                                        <!-- Kelistrikan -->
                                        <div id="tab-kelistrikan" class="p-6 hidden">
                                            <div class="space-y-3">
                                                <?php for ($i = 1; $i <= 5; $i++) {
                                                    $label = isset($specs['kelistrikan']['label_' . $i]) ? $specs['kelistrikan']['label_' . $i] : '';
                                                    $value = isset($specs['kelistrikan']['value_' . $i]) ? $specs['kelistrikan']['value_' . $i] : '';
                                                    if ($label && $value) { ?>
                                                        <div class="flex justify-between items-center py-3 border-b border-gray-100 hover:bg-gray-50 px-4 rounded-lg transition-all duration-300">
                                                            <span class="font-light text-gray-700 flex items-center text-sm">
                                                                <span class="w-1.5 h-1.5 bg-gray-800 rounded-full mr-3"></span>
                                                                <?php echo esc_html($label); ?>
                                                            </span>
                                                            <span class="text-gray-900 font-medium text-sm"><?php echo esc_html($value); ?></span>
                                                        </div>
                                                    <?php }
                                                } ?>
                                            </div>
                                        </div>

                                    </div>

                                    <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const tabs = document.querySelectorAll('#spec-tabs li');
                                        const tabContents = document.querySelectorAll('[id^="tab-"]');

                                        tabs.forEach(tab => {
                                            tab.addEventListener('click', () => {
                                                const tabId = tab.dataset.tab;

                                                tabs.forEach(t => t.classList.remove('active', 'bg-white', 'border-gray-800', 'text-gray-900'));
                                                tabContents.forEach(content => content.classList.add('hidden'));

                                                tab.classList.add('active', 'bg-white', 'border-gray-800', 'text-gray-900');
                                                document.getElementById(`tab-${tabId}`).classList.remove('hidden');
                                            });
                                        });
                                    });
                                    </script>
                                </div>
                            <?php } ?>
                        </div>
                                                
                        <!-- Kolom kanan: detail motor -->
                        <div class="space-y-6 md:space-y-8">
                            <!-- Product Title Section -->
                            <div class="bg-white rounded-3xl shadow-xl p-10 border border-gray-100 relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-gray-50 to-transparent rounded-full -mr-20 -mt-20"></div>
                                <div class="absolute bottom-0 left-0 w-32 h-32 bg-gradient-to-tr from-gray-50 to-transparent rounded-full -ml-16 -mb-16"></div>
                                <div class="relative z-10">
                                    <div class="flex items-start justify-between mb-6">
                                        <div>
                                            <div class="flex items-center space-x-4 mb-4">
                                                <div class="w-px h-8 bg-gradient-to-b from-transparent via-gray-300 to-transparent"></div>
                                                <h1 id="product-title" class="text-3xl md:text-4xl font-light text-gray-900 tracking-wide"><?php the_title(); ?></h1>
                                            </div>
                                            <div class="flex items-center space-x-6">
                                                <div class="flex items-center space-x-2">
                                                </div>
                                                <div class="flex items-center space-x-2">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <div class="h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent flex-1"></div>
                                        <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                                        <div class="h-px bg-gradient-to-r from-gray-300 to-transparent flex-1"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- === TAMPILKAN PILIH WARNA JIKA KATEGORI STANDARD === -->
                            <?php if ($is_standard && $colors) { ?>
                                <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
                                    <div class="flex items-center justify-between mb-8">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-1 h-6 bg-gradient-to-b from-transparent via-gray-400 to-transparent"></div>
                                            <label class="text-lg font-light text-gray-900 tracking-wide">Pilih Warna</label>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-4 h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div id="color-buttons" class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                        <?php foreach ($color_map as $name => $img_url) { ?>
                                            <button type="button"
                                                class="px-6 py-4 rounded-2xl border border-gray-200 text-sm font-light tracking-wide text-gray-700 hover:bg-gradient-to-r hover:from-gray-800 hover:to-gray-900 hover:!text-white hover:border-gray-800 hover:shadow-3xl hover:shadow-gray-800/25 hover:scale-105 cursor-pointer transition-all duration-300 transform hover:-translate-y-2"
                                                data-color="<?php echo esc_attr($name); ?>">
                                                <?php echo esc_html($name); ?>
                                            </button>
                                        <?php } ?>
                                    </div>
                                </div>

                                <script>
                                (function(){
                                    const colorMap = <?php echo wp_json_encode($color_map); ?>;
                                    const previewDiv = document.getElementById('color-image-preview');
                                    const buttons = document.querySelectorAll('#color-buttons button');

                                    buttons.forEach(btn => {
                                        btn.addEventListener('click', () => {
                                            const selected = btn.getAttribute('data-color');
                                            const imgUrl = colorMap[selected];
                                            if (imgUrl) {
                                                previewDiv.innerHTML = `<div class="relative w-full h-full overflow-hidden">
                                                    <img src="${imgUrl}" alt="Preview warna ${selected}" class="w-full h-full object-cover transition-all duration-700 group-hover:scale-105">
                                                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                                    <div class="absolute bottom-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                        <span class="text-xs font-semibold text-blue-900">Premium Quality</span>
                                                    </div>
                                                </div>`;
                                            }
                                            buttons.forEach(b => {
                                                b.classList.remove('bg-gradient-to-r','from-gray-800','to-gray-900','text-white','border-gray-800','shadow-3xl','shadow-gray-800/25','scale-105','-translate-y-2');
                                                b.style.color = '';
                                            });
                                            btn.classList.add('bg-gradient-to-r','from-gray-800','to-gray-900','border-gray-800','shadow-3xl','shadow-gray-800/25','scale-105','-translate-y-2');
                                            btn.style.color = 'white';
                                        });
                                    });
                                })();
                                </script>
                            <?php } ?>

                            <!-- === TAMPILKAN PILIH TIPE JIKA KATEGORI SPECIAL === -->
                            <?php if ($is_special && $tipes) { ?>
                                <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
                                    <div class="flex items-center justify-between mb-8">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-1 h-6 bg-gradient-to-b from-transparent via-gray-400 to-transparent"></div>
                                            <label class="text-lg font-light text-gray-900 tracking-wide">Pilih Tipe</label>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-4 h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div id="tipe-buttons" class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                        <?php foreach ($tipe_map as $name => $img_url) { ?>
                                            <button type="button"
                                                class="px-6 py-4 rounded-2xl border border-gray-200 text-sm font-light tracking-wide text-gray-700 hover:bg-gradient-to-r hover:from-gray-800 hover:to-gray-900 hover:!text-white hover:border-gray-800 hover:shadow-3xl hover:shadow-gray-800/25 hover:scale-105 cursor-pointer transition-all duration-300 transform hover:-translate-y-2"
                                                data-tipe="<?php echo esc_attr($name); ?>">
                                                <?php echo esc_html($name); ?>
                                            </button>
                                        <?php } ?>
                                    </div>
                                </div>

                                <script>
                                (function(){
                                    const tipeMap = <?php echo wp_json_encode($tipe_map); ?>;
                                    const previewDiv = document.getElementById('color-image-preview');
                                    const buttons = document.querySelectorAll('#tipe-buttons button');

                                    buttons.forEach(btn => {
                                        btn.addEventListener('click', () => {
                                            const selected = btn.getAttribute('data-tipe');
                                            const imgUrl = tipeMap[selected];
                                            if (imgUrl) {
                                                previewDiv.innerHTML = `<div class="relative w-full h-full overflow-hidden">
                                                    <img src="${imgUrl}" alt="Preview tipe ${selected}" class="w-full h-full object-cover transition-all duration-700 group-hover:scale-105">
                                                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                                    <div class="absolute bottom-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                        <span class="text-xs font-semibold text-blue-900">Premium Quality</span>
                                                    </div>
                                                </div>`;
                                            }
                                            buttons.forEach(b => {
                                                b.classList.remove('bg-gradient-to-r','from-gray-800','to-gray-900','text-white','border-gray-800','shadow-3xl','shadow-gray-800/25','scale-105','-translate-y-2');
                                                b.style.color = '';
                                            });
                                            btn.classList.add('bg-gradient-to-r','from-gray-800','to-gray-900','border-gray-800','shadow-3xl','shadow-gray-800/25','scale-105','-translate-y-2');
                                            btn.style.color = 'white';
                                        });
                                    });
                                })();
                                </script>
                            <?php } ?>

                            <div class="bg-white rounded-3xl shadow-xl p-6 border border-gray-100">
                                <label for="branch-selection" class="block text-lg font-bold text-gray-900 mb-4 flex items-center">
                                    <span class="w-3 h-3 bg-blue-900 rounded-full mr-3"></span>
                                    Pilih Cabang:
                                </label>
                                <select id="branch-selection" name="branch-selection" class="mt-1 block w-full pl-4 pr-10 py-4 text-base border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-900 focus:border-blue-900 transition-all duration-300 bg-white font-medium">
                                    <option value="mekar-bintaro">Mekar Bintaro</option>
                                    <option value="mekar-bogor">Mekar Bogor</option>
                                    <option value="mekar-cibinong">Mekar Cibinong</option>
                                    <option value="mekar-flagship">Mekar Flagship Shop</option>
                                </select>
                            </div>
                            
                            <div class="price-section mt-8 bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                                <div class="bg-gradient-to-r from-gray-800 to-gray-900 p-6 relative overflow-hidden">
                                    <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -mr-12 -mt-12"></div>
                                    <h3 class="text-2xl font-light text-white flex items-center relative z-10 tracking-wide">
                                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Harga Premium
                                    </h3>
                                </div>
                                <div class="p-6">
                                    <div id="harga-label" class="text-sm text-gray-600 mb-4 font-bold uppercase tracking-wide">Harga Rekomendasi OTR Jakarta</div>
                                    <div class="flex justify-between items-center py-4 border-b border-gray-100 hover:bg-gray-50 px-6 rounded-xl transition-all duration-300">
                                        <span class="font-bold text-gray-800 flex items-center text-lg">
                                            <span class="w-2 h-2 bg-red-600 rounded-full mr-3"></span>
                                            Harga Motor
                                        </span>
                                        <span id="harga-motor" class="text-gray-900 font-black text-2xl">Rp <?php echo number_format(get_field('harga_bintaro'), 0, ',', '.'); ?></span>
                                    </div>
                                </div>
                            </div>

                            <button id="whatsapp-button" class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-500 text-white font-black py-5 px-6 rounded-2xl shadow-2xl hover:shadow-3xl transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center space-x-3 text-lg">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.149-.67.149-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414-.074-.123-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                <span>Hubungi Via WhatsApp</span>
                            </button>

                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile; ?>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const branchSelect = document.getElementById('branch-selection');
        const hargaMotor = document.getElementById('harga-motor');
        const hargaLabel = document.getElementById('harga-label');

        // Data harga untuk setiap cabang
        const hargaData = {
            'mekar-bintaro': <?php echo get_field('harga_bintaro') ?: 0; ?>,
            'mekar-bogor': <?php echo get_field('harga_bogor') ?: 0; ?>,
            'mekar-cibinong': <?php echo get_field('harga_cibinong') ?: 0; ?>,
            'mekar-flagship': <?php echo get_field('harga_flagship') ?: 0; ?>
        };

        function updateHarga() {
            if (branchSelect && hargaMotor && hargaLabel) {
                const selected = branchSelect.value;
                const harga = hargaData[selected];

                if (harga && harga > 0) {
                    hargaMotor.textContent = 'Rp ' + harga.toLocaleString('id-ID');
                }

                if (selected === 'mekar-bintaro') {
                    hargaLabel.textContent = 'Harga Rekomendasi OTR Jakarta';
                } else if (selected === 'mekar-bogor' || selected === 'mekar-cibinong') {
                    hargaLabel.textContent = 'Harga Rekomendasi OTR Bogor';
                } else if (selected === 'mekar-flagship') {
                    hargaLabel.textContent = 'Harga Rekomendasi OTR Jakarta';
                } else {
                    hargaLabel.textContent = 'Harga Rekomendasi';
                }
            }
        }

        if (branchSelect) {
            branchSelect.addEventListener('change', updateHarga);
        }
        
        // Initialize harga on page load
        updateHarga();
    });
    </script>

<?php get_template_part('layouts/footer'); ?>
