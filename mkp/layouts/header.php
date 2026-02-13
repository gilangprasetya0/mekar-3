<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --font-primary: "Helvetica Neue", Helvetica, Arial, sans-serif;
        }
        #main-header {
            font-family: var(--font-primary);
        }
        .glass-morphism {
            background: rgba(255, 255, 255, 0.4) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07) !important;
            box-sizing: border-box;
        }
        .glass-morphism-dark {
             background: rgba(255, 255, 255, 0.1) !important;
             backdrop-filter: blur(20px) !important;
             -webkit-backdrop-filter: blur(20px) !important;
             border: 1px solid rgba(255, 255, 255, 0.1) !important;
             box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2) !important;
         }
         .glass-morphism-gray {
              background: rgba(31, 41, 55, 0.15) !important; /* Darker gray (Gray 800) with subtle opacity */
              backdrop-filter: blur(20px) !important;
              -webkit-backdrop-filter: blur(20px) !important;
              border: 1px solid rgba(255, 255, 255, 0.2) !important;
              box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.15) !important;
          }
     </style>
    <?php wp_head(); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="fixed top-0 left-0 right-0 z-50 transition-all duration-500" id="main-header">

    <div class="max-w-6xl mx-auto mt-4 px-4 md:px-6">
        <div class="glass-morphism rounded-2xl md:rounded-full transition-all duration-500 ease-in-out ring-1 ring-white/90">
            <div class="px-4 md:px-8 ">
                <div class="flex items-center justify-between h-16 md:h-20" id="header-container">
                    
                    <div class="flex-shrink-0">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="focus:outline-none block transition-transform hover:scale-105" aria-label="Yamaha Mekar Motor">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/mkp_header.png"
                                 alt="Yamaha Mekar Motor"
                                 class="h-8 md:h-10 w-auto object-contain">
                        </a>
                    </div>

                    <nav class="hidden lg:flex items-center gap-1">
                        <?php 
                        $nav_items = [
                            ['label' => 'Beranda', 'url' => '/'],
                            ['label' => 'Tentang Kami', 'url' => '/about'],
                            ['label' => 'Berita', 'url' => '/news'],
                            ['label' => 'Kontak', 'url' => '/contact']
                        ];
                        foreach ($nav_items as $item): 
                            $is_active = (strpos($_SERVER['REQUEST_URI'], $item['url']) !== false && $item['url'] != '/') || (is_front_page() && $item['url'] == '/');
                        ?>
                            <a href="<?php echo esc_url(home_url($item['url'])); ?>"
                               class="px-5 py-2 rounded-full text-[13px] font-bold transition-all duration-300 <?php echo $is_active ? 'bg-yamahaBlue text-white shadow-lg shadow-yamahaBlue/20' : 'text-gray-700 hover:bg-white/40 hover:text-yamahaBlue hover:shadow-sm'; ?>">
                                <?php echo $item['label']; ?>
                            </a>
                        <?php endforeach; ?>

                        <div class="relative group ml-1">
                            <button type="button" 
                                    onclick="toggleProductDropdown()"
                                    class="px-5 py-2 rounded-full text-[13px] font-bold text-gray-700 hover:bg-white/40 hover:text-yamahaBlue transition-all flex items-center gap-1 focus:outline-none">
                                Product
                                <svg id="product-arrow-desktop" class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div id="product-dropdown" class="absolute left-0 mt-3 w-64 bg-white/80 backdrop-blur-2xl rounded-2xl shadow-[0_20px_40px_rgba(0,51,160,0.15)] border border-white/40 py-3 opacity-0 invisible transition-all duration-300 transform translate-y-2 z-50">
                                <div class="px-2 space-y-1">
                                    <a href="<?php echo esc_url(home_url('/motor')); ?>" class="group flex items-center gap-4 px-4 py-3 rounded-xl bg-yamahaBlue transition-all">
                                        <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-white/10 overflow-hidden transition-colors">
                                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/motor.png" class="w-8 h-8 object-contain brightness-0 invert transition-all" alt="Motor">
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-white group-hover:text-white transition-colors">Motor</span>
                                            <span class="text-[10px] text-gray-500 font-medium group-hover:text-white/80 transition-colors">Explore Yamaha Models</span>
                                        </div>
                                    </a>
                                    <a href="<?php echo esc_url(home_url('/accessories')); ?>" class="group flex items-center gap-4 px-4 py-3 rounded-xl bg-yamahaBlue">
                                        <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-white/10 overflow-hidden transition-colors">
                                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ban.png" class="w-6 h-6 object-contain brightness-0 invert transition-all" alt="Accessories">
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-white group-hover:text-white transition-colors">Accessories</span>
                                            <span class="text-[10px] text-gray-500 font-medium group-hover:text-white/80 transition-colors">Genuine Parts & Gear</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </nav>

                    <div class="flex items-center gap-3">
                        <a href="<?php echo esc_url(home_url('/booking')); ?>"
                           class="hidden md:inline-flex items-center px-8 py-2.5 rounded-full bg-yamahaRed text-xs font-bold text-white shadow-lg shadow-yamahaRed/30 hover:bg-red-700 hover:scale-105 transition-all overflow-hidden">
                            <span class="relative z-10">Booking</span>
                        </a>

                        <button class="lg:hidden p-2.5 rounded-xl bg-white/40 text-gray-900 focus:outline-none hover:bg-white/60 transition-colors border border-white/40" onclick="toggleMobileMenu()">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="fixed inset-0 z-[60] bg-white/20 backdrop-blur-2xl hidden lg:hidden transition-all duration-300">
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between px-6 py-6 border-b border-white/20">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/mkp_header.png" class="h-8 w-auto" alt="Logo">
                <button class="p-2 rounded-full bg-white/40 text-gray-500 border border-white/40" onclick="toggleMobileMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="flex-1 overflow-y-auto px-6 py-8 space-y-8">
                <div class="space-y-4">
                    <p class="text-[10px] font-bold text-yamahaBlue uppercase tracking-[0.2em] opacity-60 px-1">Navigasi</p>
                    <div class="grid gap-4">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center justify-between group">
                            <span class="text-2xl font-bold transition-colors <?php echo is_front_page() ? 'text-yamahaBlue' : 'text-gray-700 group-hover:text-yamahaBlue'; ?>">Beranda</span>
                            <i class="fas fa-chevron-right text-sm opacity-20 group-hover:opacity-100 group-hover:text-yamahaBlue transition-all"></i>
                        </a>
                        <a href="<?php echo esc_url(home_url('/about')); ?>" class="flex items-center justify-between group">
                            <span class="text-2xl font-bold transition-colors <?php echo (strpos($_SERVER['REQUEST_URI'], '/about') !== false) ? 'text-yamahaBlue' : 'text-gray-700 group-hover:text-yamahaBlue'; ?>">Tentang Kami</span>
                            <i class="fas fa-chevron-right text-sm opacity-20 group-hover:opacity-100 group-hover:text-yamahaBlue transition-all"></i>
                        </a>
                        <a href="<?php echo esc_url(home_url('/news')); ?>" class="flex items-center justify-between group">
                            <span class="text-2xl font-bold transition-colors <?php echo (strpos($_SERVER['REQUEST_URI'], '/news') !== false) ? 'text-yamahaBlue' : 'text-gray-700 group-hover:text-yamahaBlue'; ?>">Berita</span>
                            <i class="fas fa-chevron-right text-sm opacity-20 group-hover:opacity-100 group-hover:text-yamahaBlue transition-all"></i>
                        </a>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="flex items-center justify-between group">
                            <span class="text-2xl font-bold transition-colors <?php echo (strpos($_SERVER['REQUEST_URI'], '/contact') !== false) ? 'text-yamahaBlue' : 'text-gray-700 group-hover:text-yamahaBlue'; ?>">Kontak</span>
                            <i class="fas fa-chevron-right text-sm opacity-20 group-hover:opacity-100 group-hover:text-yamahaBlue transition-all"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-white/10 backdrop-blur-md space-y-3 border-t border-white/20">
                <p class="text-[10px] font-bold text-yamahaBlue uppercase tracking-[0.2em] opacity-60 px-1 mb-2">Produk Kami</p>
                <div class="grid grid-cols-2 gap-2">
                    <a href="<?php echo esc_url(home_url('/motor')); ?>" class="group flex items-center justify-between p-3 rounded-xl bg-yamahaBlue border border-white/60 shadow-sm transition-all">
                        <span class="text-sm font-bold text-white">Motor</span>
                        <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-white/10 overflow-hidden transition-colors">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/motor.png" class="w-7 h-7 object-contain brightness-0 invert transition-all" alt="Motor">
                        </div>
                    </a>
                    <a href="<?php echo esc_url(home_url('/accessories')); ?>" class="group flex items-center justify-between p-3 rounded-xl bg-yamahaBlue border border-white/60 shadow-sm transition-all">
                        <span class="text-sm font-bold text-white group-hover:text-white transition-colors">Accessories</span>
                        <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-white/10 overflow-hidden transition-colors">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ban.png" class="w-5 h-5 object-contain brightness-0 invert transition-all" alt="Accessories">
                        </div>
                    </a>
                </div>

                <a href="<?php echo esc_url(home_url('/booking')); ?>" class="block w-full py-4 mt-2 rounded-2xl bg-yamahaRed text-white text-center font-bold shadow-lg shadow-yamahaRed/20 hover:bg-red-700">
                    Booking Service
                </a>
            </div>
        </div>
    </div>
</header>

<script>
// Logic Dropdown Product Desktop
function toggleProductDropdown() {
    const dropdown = document.getElementById('product-dropdown');
    const arrow = document.getElementById('product-arrow-desktop');
    const isHidden = dropdown.classList.contains('opacity-0');

    if (isHidden) {
        dropdown.classList.remove('opacity-0', 'invisible', 'translate-y-2');
        dropdown.classList.add('opacity-100', 'visible', 'translate-y-0');
        arrow.style.transform = 'rotate(180deg)';
    } else {
        dropdown.classList.add('opacity-0', 'invisible', 'translate-y-2');
        dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
        arrow.style.transform = 'rotate(0deg)';
    }
}

// Logic Mobile Menu
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
    document.body.classList.toggle('overflow-hidden');
}

// Logic Mobile Dropdowns
function toggleMobileDropdown(id) {
    const content = document.getElementById(id);
    if (!content) return;
    const arrow = document.getElementById('mobile-arrow');
    content.classList.toggle('hidden');
    if (arrow) arrow.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
}
// Logic Mobile Dropdowns

// Close dropdowns when clicking outside
document.addEventListener('click', function(e) {
    const productCont = document.querySelector('.group.relative.ml-1');
    if (productCont && !productCont.contains(e.target)) {
        const dropdown = document.getElementById('product-dropdown');
        const arrow = document.getElementById('product-arrow-desktop');
        dropdown.classList.add('opacity-0', 'invisible', 'translate-y-2');
        arrow.style.transform = 'rotate(0deg)';
    }
});

// Header scroll effect
window.addEventListener('scroll', function() {
    const navContainer = document.querySelector('#main-header .glass-morphism');
    const heightContainer = document.getElementById('header-container');
    
    if (window.scrollY > 20) {
        navContainer.style.backgroundColor = 'rgba(255, 255, 255, 0.6)';
        navContainer.classList.add('shadow-xl');
    } else {
        navContainer.style.backgroundColor = 'rgba(255, 255, 255, 0.4)';
        navContainer.classList.remove('shadow-xl');
    }
});
</script>
