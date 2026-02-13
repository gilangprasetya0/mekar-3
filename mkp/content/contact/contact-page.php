<!-- Font Imports -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
  :root {
    --mk-navy-dark: #001F3F;
    --mk-navy: #003366;
    --mk-navy-light: #00509D;
    --mk-blur: 16px;
    --mk-r2: 16px;
    --mk-r3: 22px;
    --mk-e2: 0 18px 46px rgba(0, 31, 63, .2);
    --font-primary: "Helvetica Neue", Helvetica, Arial, sans-serif;
  }

  .font-primary { font-family: var(--font-primary); }
</style>

<section class="relative min-h-screen flex items-start justify-center pt-32 pb-20 px-4 overflow-hidden font-primary bg-[#001F3F]">
    
    <div class="absolute inset-0 z-0">

        <div 
           class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-transform duration-1000 scale-105 opacity-30 lazy-bg"
            data-bg="<?php echo get_template_directory_uri(); ?>/assets/images/contact.png"
        ></div>

        <div class="absolute inset-0 bg-gradient-to-br from-[#001F3F]/95 via-[#001F3F]/80 to-[#001F3F]/95"></div>
        <div class="absolute inset-0 opacity-10 mix-blend-overlay" 
             style="background-image: repeating-linear-gradient(90deg, rgba(255,255,255,0.05) 0, rgba(255,255,255,0.05) 1px, transparent 1px, transparent 24px);"></div>

        <div class="absolute top-[-10%] left-[-10%] w-[600px] h-[600px] bg-[#003366]/30 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-[#00509D]/20 rounded-full blur-[120px] animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative z-10 w-full max-w-6xl mx-auto flex flex-col lg:flex-row gap-10 lg:gap-12 items-stretch">

        <div class="w-full lg:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php
            $locations = [
                [
                    'name' => 'MEKAR BOGOR',
                    'address' => 'Jl. Pajajaran No.17, RT.01/RW.04, Babakan, Kecamatan Bogor Tengah, Kota Bogor, Jawa Barat 16128',
                    'whatsapp_sales' => '6287716160817',
                    'whatsapp_services' => '6287773791919',
                    'maps' => 'https://www.google.com/maps/dir//Showroom+Yamaha+Mekar+Motor+Bogor,+Jl.+Raya+Pajajaran+No.17,+Babakan,+Kecamatan+Bogor+Tengah,+Kota+Bogor,+Jawa+Barat+16128/@-6.591101,106.7350196,12z/data=!4m12!4m11!1m0!1m5!1m1!1s0x2e69c5aa6e69148d:0x84326b33e41fdeb6!2m2!1d106.8050613!2d-6.5911059!2m3!6e0!7e2!8j1673514300?entry=ttu&g_ep=EgoyMDI2MDEyMS4wIKXMDSoASAFQAw%3D%3D'
                ],
                [
                    'name' => 'MEKAR CIBINONG',
                    'address' => 'Jl. Raya Mayor Oking Jaya Atmaja No.88A, Cirimekar, Kecamatan Cibinong, Kabupaten Bogor, Jawa Barat 16918',
                    'whatsapp_sales' => '6287816160817',
                    'whatsapp_services' => '6281818122225',
                    'maps' => 'https://www.google.com/maps/dir//Yamaha+Service+Center+Mekar+Motor+cibinong,+Jl.+Raya+Mayor+Oking+Jaya+Atmaja+No.88A,+Cirimekar,+Kec.+Cibinong,+Kabupaten+Bogor,+Jawa+Barat+16918/@-6.470536,106.791412,12z/data=!3m1!4b1!4m8!4m7!1m0!1m5!1m1!1s0x2e69c10d82ebac57:0x906022eafb7b0869!2m2!1d106.8614537!2d-6.4705408'
                ],
                [
                    'name' => 'MEKAR BINTARO',
                    'address' => 'Jl. RC. Veteran Raya No.162, RT.1/RW.6, Bintaro, Kecamatan Pesanggrahan, Kota Jakarta Selatan, DKI Jakarta 12330',
                    'whatsapp_sales' => '6281555301191',
                    'whatsapp_services' => '6282121999772',
                    'maps' => 'https://www.google.com/maps/dir//Yamaha+Mekar+Bintaro+Service+Shop/@-6.2698459,106.6951892,12z/data=!4m8!4m7!1m0!1m5!1m1!1s0x2e69f1805507bc81:0xc441d3688c1b9db!2m2!1d106.7652309!2d-6.2698505'
                ],
                [
                    'name' => 'MEKAR FLAGSHIP SHOP',
                    'address' => 'Jl. Letjen Suprapto Jl. Cemp. Putih No.402, RT.9/RW.7, Cemp. Putih Tim., Kec. Cemp. Putih, Kota Jakarta Pusat, DKI Jakarta 10510',
                    'whatsapp_sales' => '6287716160815',
                    'whatsapp_services' => '6287716160815',
                    'maps' => 'https://www.google.com/maps/dir//Yamaha+Flagship+Shop,+Jl.+Letjen+Suprapto+Jl.+Cemp.+Putih+No.402,+RT.9%2FRW.7,+East+Cempaka+Putih,+Cempaka+Putih,+Central+Jakarta+City,+Jakarta+10510/@-6.1688646,106.8709545,17z/data=!4m16!1m7!3m6!1s0x2e69f506a0ebd3d1:0x7d1572081c10a8d4!2sYamaha+Flagship+Shop!8m2!3d-6.1688646!4d106.8709545!16s%2Fg%2F1vyr83xg!4m7!1m0!1m5!1m1!1s0x2e69f506a0ebd3d1:0x7d1572081c10a8d4!2m2!1d106.8709545!2d-6.1688646?entry=ttu&g_ep=EgoyMDI2MDExMS4wIKXMDSoKLDEwMDc5MjA3M0gBUAM%3D'
                ]
            ];
            foreach ($locations as $loc) :
            ?>
            <div class="group relative bg-white/[0.04] hover:bg-white/[0.07] backdrop-blur-[20px] border border-white/[0.08] hover:border-[#00509D]/30 rounded-[24px] p-7 lg:p-9 flex flex-col shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden">

                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-[#00509D] to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="mb-5 lg:mb-8">
                    <h3 class="text-white text-xl lg:text-2xl font-bold tracking-tight transition-colors duration-300">
                        <?php echo esc_html($loc['name']); ?>
                    </h3>

                </div>
                
                <div class="mb-6 lg:mb-10">
                    <p class="text-white/80 text-sm lg:text-[13px] leading-relaxed font-normal">
                        <?php echo nl2br(esc_html($loc['address'])); ?>
                    </p>
                </div>

                <div class="space-y-3 lg:space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <a href="https://wa.me/<?php echo esc_attr($loc['whatsapp_sales']); ?>" target="_blank" 
                           class="flex items-center justify-center gap-2 py-3 bg-white/[0.03] hover:bg-[#003366]/20 text-white/60 hover:text-white rounded-[14px] text-[11px] font-bold uppercase tracking-wider transition-all duration-300 border border-white/10 hover:border-[#00509D]/40">
                            <i class="fab fa-whatsapp text-sm"></i>
                            SALES
                        </a>
                        <a href="https://wa.me/<?php echo esc_attr($loc['whatsapp_services']); ?>" target="_blank" 
                           class="flex items-center justify-center gap-2 py-3 bg-white/[0.03] hover:bg-[#003366]/20 text-white/60 hover:text-white rounded-[14px] text-[11px] font-bold uppercase tracking-wider transition-all duration-300 border border-white/10 hover:border-[#00509D]/40">
                            <i class="fab fa-whatsapp text-sm"></i>
                            SERVICE
                        </a>
                    </div>
                    <a href="<?php echo esc_url($loc['maps']); ?>" target="_blank" 
                       class="flex items-center justify-center gap-2 py-3.5 bg-[#003366] hover:bg-[#00509D] text-white rounded-full text-[11px] font-bold uppercase tracking-[0.1em] transition-all duration-300 shadow-lg shadow-black/20 hover:scale-[1.02]">
                        <i class="fas fa-map-marker-alt text-sm"></i>
                        PETUNJUK ARAH
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="w-full lg:w-1/3 bg-white/[0.03] backdrop-blur-[40px] border border-white/10 rounded-[22px] md:rounded-[30px] relative flex flex-col pt-7 lg:pt-9 shadow-2xl overflow-hidden">

            <div class="absolute top-[-5%] right-[-5%] w-48 h-48 lg:w-64 lg:h-64 bg-[#003366]/20 rounded-full blur-[60px] lg:blur-[80px]"></div>
            
            <div class="relative z-10 px-6 lg:px-8">
                <h2 class="text-white text-3xl lg:text-4xl font-bold leading-[0.8] mb-3 uppercase tracking-tighter">
                    HUBUNGI<br/>
                    <span class="text-[#00509D]">KAMI</span>
                </h2>
            </div>
            
            <div class="mt-auto relative group">
                <!-- Subtle Gradient Overlay for Image -->
                <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-[#001F3F] to-transparent z-10"></div>
                <img 
                    src="<?php echo get_template_directory_uri(); ?>/assets/images/woman.png" 
                    alt="Hubungi Kami" 
                    class="w-full h-auto object-contain transform translate-y-2 scale-110 group-hover:scale-105 transition-transform duration-1000 relative z-0 filter drop-shadow-[0_20px_50px_rgba(0,0,0,0.5)]"
                >
            </div>
        </div>

    </div>
</section>