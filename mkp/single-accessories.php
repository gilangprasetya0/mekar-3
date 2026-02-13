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
                        <h1 class="text-3xl md:text-4xl font-light tracking-wide">Accessories Collection</h1>
                    </div>
                    <p class="text-gray-300 mt-2 text-sm tracking-widest uppercase">Enhance Your Riding Experience</p>
                </div>
                <div class="hidden md:flex items-center space-x-4">
                </div>
            </div>
        </div>
    </div>

    <main id="main" class="site-main">

        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <div class="container mx-auto px-4 py-16">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                        
                        <!-- Kolom kiri: preview gambar + galeri -->
                        <div class="space-y-6 md:space-y-8">
                            <!-- Premium Image Preview -->
                            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100 relative">
                                <div class="aspect-square relative group bg-gradient-to-br from-gray-50 via-white to-gray-100">
                                    <?php 
                                    $foto_1 = get_field('foto_1');
                                    if ($foto_1 && !empty($foto_1['url'])) { ?>
                                        <div class="relative w-full h-full overflow-hidden">
                                            <img src="<?php echo esc_url($foto_1['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="w-full h-full object-cover transition-all duration-1000 group-hover:scale-105">
                                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                                            <div class="absolute bottom-6 right-6 bg-white/95 backdrop-blur-md px-4 py-3 rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-700 transform translate-y-2 group-hover:translate-y-0 shadow-2xl border border-gray-100">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                                    <span class="text-sm font-light text-gray-800 tracking-wide">Premium Selection</span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <div class="bg-gray-100 w-full h-full flex items-center justify-center">
                                            <span class="text-gray-400">No image available</span>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>

                            <!-- Gambar Tambahan (foto_2, foto_3, foto_4) -->
                            <?php 
                            $additional_images = [];
                            for ($i = 2; $i <= 4; $i++) {
                                $img = get_field("foto_{$i}");
                                if ($img && !empty($img['url'])) {
                                    $additional_images[] = $img;
                                }
                            }

                            if (!empty($additional_images)): ?>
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
                                    <div class="accessories-gallery grid grid-cols-3 gap-6">
                                        <?php foreach ($additional_images as $image): ?>
                                            <div class="relative group overflow-hidden rounded-2xl border border-gray-100 hover:border-gray-300 transition-all duration-500 shadow-sm hover:shadow-xl">
                                                <a href="<?php echo esc_url($image['url']); ?>" class="block">
                                                    <img src="<?php echo esc_url($image['sizes']['thumbnail'] ?? $image['url']); ?>" 
                                                         alt="<?php echo esc_attr($image['alt'] ?? ''); ?>" 
                                                         class="w-full h-28 object-cover transition-all duration-700 group-hover:scale-105 group-hover:brightness-105" />
                                                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                                    <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-md w-7 h-7 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 transform scale-90 group-hover:scale-100 shadow-lg">
                                                        <svg class="w-3.5 h-3.5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        </svg>
                                                    </div>
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                                                
                        <!-- Kolom kanan: detail produk -->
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

                            <!-- Kategori & Subkategori -->
                            <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
                                <div class="flex items-center justify-between mb-8">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-1 h-6 bg-gradient-to-b from-transparent via-gray-400 to-transparent"></div>
                                        <label class="text-lg font-light text-gray-900 tracking-wide">Kategori</label>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-4 h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <?php 
                                    $kategori_terms = wp_get_post_terms(get_the_ID(), 'kategori_accessories');
                                    $subkategori_terms = wp_get_post_terms(get_the_ID(), 'subkategori_accessories');
                                    
                                    foreach ($kategori_terms as $term) {
                                        echo '<span class="px-3 py-1 bg-blue-100 text-blue-700 text-sm font-medium rounded-full">' . esc_html($term->name) . '</span>';
                                    }
                                    foreach ($subkategori_terms as $term) {
                                        echo '<span class="px-3 py-1 bg-gray-100 text-gray-700 text-sm font-medium rounded-full">' . esc_html($term->name) . '</span>';
                                    }
                                    ?>
                                </div>
                            </div>

                            <!-- Deskripsi -->
                            <?php 
                            $deskripsi = get_field('deskripsi_accessories');
                            if ($deskripsi) { ?>
                                <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
                                    <div class="flex items-center justify-between mb-8">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-1 h-6 bg-gradient-to-b from-transparent via-gray-400 to-transparent"></div>
                                            <label class="text-lg font-light text-gray-900 tracking-wide">Deskripsi Produk</label>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-4 h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="prose prose-sm max-w-none text-gray-700">
                                        <?php echo $deskripsi; ?>
                                    </div>
                                </div>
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
                                            Harga Accessories
                                        </span>
                                        <span id="harga-accessories" class="text-gray-900 font-black text-2xl">Rp <?php echo number_format(get_field('harga_bintaro'), 0, ',', '.'); ?></span>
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
        const hargaAccessories = document.getElementById('harga-accessories');
        const hargaLabel = document.getElementById('harga-label');

        // Data harga untuk setiap cabang
        const hargaData = {
            'mekar-bintaro': <?php echo get_field('harga_bintaro') ?: 0; ?>,
            'mekar-bogor': <?php echo get_field('harga_bogor') ?: 0; ?>,
            'mekar-cibinong': <?php echo get_field('harga_cibinong') ?: 0; ?>,
            'mekar-flagship': <?php echo get_field('harga_flagship') ?: 0; ?>
        };

        function updateHarga() {
            if (branchSelect && hargaAccessories && hargaLabel) {
                const selected = branchSelect.value;
                const harga = hargaData[selected];

                if (harga && harga > 0) {
                    hargaAccessories.textContent = 'Rp ' + harga.toLocaleString('id-ID');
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

        // Lightbox untuk gallery dengan navigasi
        const galleryLinks = document.querySelectorAll('.accessories-gallery a');
        const galleryImages = Array.from(galleryLinks).map(link => link.href);
        
        galleryLinks.forEach(function(link, index) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                createLightbox(index);
            });
        });

        function createLightbox(startIndex) {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4';
            
            const currentIndex = { value: startIndex };
            
            function updateModal() {
                modal.innerHTML = `
                    <div class="relative max-w-4xl max-h-full w-full flex items-center justify-center">
                        <!-- Previous Button -->
                        ${galleryImages.length > 1 ? `
                            <button onclick="navigateGallery(-1)" class="absolute left-4 z-10 bg-white/20 backdrop-blur-sm text-white p-3 rounded-full hover:bg-white/30 transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>
                        ` : ''}
                        
                        <!-- Image -->
                        <img src="${galleryImages[currentIndex.value]}" alt="Gallery Image ${currentIndex.value + 1}" class="max-w-full max-h-full object-contain">
                        
                        <!-- Next Button -->
                        ${galleryImages.length > 1 ? `
                            <button onclick="navigateGallery(1)" class="absolute right-4 z-10 bg-white/20 backdrop-blur-sm text-white p-3 rounded-full hover:bg-white/30 transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        ` : ''}
                        
                        <!-- Close Button -->
                        <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300 z-10">
                            &times;
                        </button>
                        
                        <!-- Image Counter -->
                        ${galleryImages.length > 1 ? `
                            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-white/20 backdrop-blur-sm text-white px-4 py-2 rounded-full text-sm">
                                ${currentIndex.value + 1} / ${galleryImages.length}
                            </div>
                        ` : ''}
                    </div>
                `;
                
                // Update navigation functions
                window.navigateGallery = function(direction) {
                    currentIndex.value = (currentIndex.value + direction + galleryImages.length) % galleryImages.length;
                    updateModal();
                };
                
                window.closeLightbox = function() {
                    document.body.removeChild(modal);
                    delete window.navigateGallery;
                    delete window.closeLightbox;
                };
            }
            
            updateModal();
            document.body.appendChild(modal);
            
            // Keyboard navigation
            const handleKeydown = (e) => {
                if (e.key === 'ArrowLeft') {
                    window.navigateGallery(-1);
                } else if (e.key === 'ArrowRight') {
                    window.navigateGallery(1);
                } else if (e.key === 'Escape') {
                    window.closeLightbox();
                }
            };
            
            document.addEventListener('keydown', handleKeydown);
            
            // Close on background click
            modal.onclick = (e) => { 
                if (e.target === modal) {
                    window.closeLightbox();
                    document.removeEventListener('keydown', handleKeydown);
                }
            };
            
            // Cleanup keyboard listener when modal is closed
            const originalCloseLightbox = window.closeLightbox;
            window.closeLightbox = function() {
                originalCloseLightbox();
                document.removeEventListener('keydown', handleKeydown);
            };
        }
        
        // WhatsApp button functionality
        const whatsappButton = document.getElementById('whatsapp-button');
        if (whatsappButton) {
            whatsappButton.addEventListener('click', function() {
                const productName = document.getElementById('product-title').textContent;
                const selectedBranch = document.getElementById('branch-selection').value;
                const branchName = document.getElementById('branch-selection').options[document.getElementById('branch-selection').selectedIndex].text;
                
                const message = `Halo, saya tertarik dengan accessories "${productName}" di cabang ${branchName}. Mohon informasi lebih lanjut.`;
                const whatsappUrl = `https://wa.me/628123456789?text=${encodeURIComponent(message)}`;
                
                window.open(whatsappUrl, '_blank');
            });
        }
    });
    </script>

<?php get_template_part('layouts/footer'); ?>
