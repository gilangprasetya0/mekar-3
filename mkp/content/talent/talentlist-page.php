<?php
/*
Template Name: Talent List Page
*/
?>

<section class="relative min-h-screen flex items-start justify-center overflow-hidden font-sans bg-[#0B1220]">
    <!-- Background Layers -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-transform duration-1000 scale-105 opacity-50"
             style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/bengkel.png');"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-[#0B1220]/90 via-[#0B1220]/70 to-[#0B1220]/90"></div>
        <div class="absolute inset-0 opacity-20 mix-blend-overlay" 
             style="background-image: repeating-linear-gradient(90deg, rgba(255,255,255,0.05) 0, rgba(255,255,255,0.05) 1px, transparent 1px, transparent 24px);"></div>
        <div class="absolute top-[-10%] left-[-10%] w-[600px] h-[600px] bg-blue-600/10 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-red-600/10 rounded-full blur-[120px] animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 pt-32 pb-20">
        
        <!-- Hero Section -->
        <div class="mb-24 animate-fade-in text-center">
            <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-red-500/10 text-red-400 font-black text-[10px] uppercase tracking-[0.4em] mb-8 mx-auto">
                <span class="w-2 h-2 rounded-full bg-red-400 animate-ping"></span>
                Creative Hub
            </div>
            
            <h1 class="text-white text-6xl md:text-8xl font-black leading-[0.85] tracking-tighter mb-10 italic uppercase">
                OUR CREATIVE <br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 via-blue-600 to-red-600">TALENT LIST.</span>
            </h1>
            
            <p class="text-white/70 text-xl md:text-2xl leading-relaxed max-w-3xl mb-12 font-medium mx-auto">
                Kumpulan talenta kreatif yang berkolaborasi dengan <span class="text-white font-bold">Mekar Motor</span> untuk menciptakan konten-konten luar biasa.
            </p>
        </div>

        <!-- Talent Grid -->
        <div class="mb-40">
            <?php
            $talent_query = new WP_Query(array(
                'post_type' => 'talent',
                'posts_per_page' => 12,
            ));
            if ($talent_query->have_posts()) : ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    <?php while ($talent_query->have_posts()) : $talent_query->the_post(); ?>
                        <div class="group relative rounded-[2.5rem] overflow-hidden bg-white/[0.03] border border-white/10 hover:border-blue-500/50 transition-all duration-700 aspect-[3/4]">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="absolute inset-0">
                                    <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover group-hover:scale-110 transition-all duration-1000']); ?>
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1220] via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                                <div class="text-blue-400 text-[10px] font-black uppercase tracking-[0.3em] mb-2">Creative Talent</div>
                                <h3 class="text-white text-2xl font-black tracking-tighter mb-4 italic">
                                    <?php the_title(); ?>
                                </h3>
                                
                                <div class="flex gap-3 opacity-0 group-hover:opacity-100 transition-opacity delay-200">
                                    <a href="<?php the_permalink(); ?>" class="h-10 w-10 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center text-white hover:bg-red-600 hover:border-red-600 transition-all">
                                        <i class="fa-solid fa-link text-xs"></i>
                                    </a>
                                    <a href="#" class="h-10 w-10 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center text-white hover:bg-blue-600 hover:border-blue-600 transition-all">
                                        <i class="fa-brands fa-instagram text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <div class="text-center py-32 bg-white/5 rounded-[4rem] border border-dashed border-white/10">
                    <div class="h-20 w-20 rounded-3xl bg-white/5 flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-users-slash text-white/20 text-3xl"></i>
                    </div>
                    <p class="text-white/40 font-bold uppercase tracking-[0.3em]">Talent list is currently empty.</p>
                    <p class="text-white/20 text-sm mt-2">Check back later for our new collaborations.</p>
                </div>
            <?php endif; wp_reset_postdata(); ?>
        </div>

        <!-- Join Talent CTA -->
        <div class="relative p-12 md:p-20 rounded-[4rem] bg-white/[0.03] border border-white/10 backdrop-blur-xl overflow-hidden group text-center">
            <div class="absolute top-[-20%] left-[-10%] w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-[-20%] right-[-10%] w-[500px] h-[500px] bg-red-600/10 rounded-full blur-[120px]"></div>
            
            <div class="relative z-10">
                <h2 class="text-white text-4xl md:text-6xl font-black tracking-tighter leading-none mb-8 italic uppercase">
                    INGIN BERKOLABORASI <br/>
                    <span class="text-blue-500">DENGAN KAMI?</span>
                </h2>
                <p class="text-white/60 text-xl font-medium max-w-2xl mx-auto mb-12">
                    Kami selalu membuka pintu bagi para content creator, influencer, dan talenta kreatif lainnya untuk tumbuh bersama Mekar Motor.
                </p>
                
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="group inline-flex items-center justify-center rounded-3xl bg-gradient-to-r from-blue-600 to-blue-800 px-12 py-6 font-black text-white hover:shadow-2xl hover:shadow-blue-600/40 transition-all duration-500">
                    JOIN OUR TALENT HUB
                    <i class="fa-solid fa-star ml-3 group-hover:rotate-180 transition-transform duration-700"></i>
                </a>
            </div>
        </div>

    </div>
</section>