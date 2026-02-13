<?php
/*
Template Name: Career Page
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
        <div class="mb-32 animate-fade-in">
            <div class="max-w-4xl">
                <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-blue-500/10 text-blue-400 font-black text-[10px] uppercase tracking-[0.4em] mb-8">
                    <span class="w-2 h-2 rounded-full bg-blue-400 animate-ping"></span>
                    Join Our Excellence
                </div>
                
                <h1 class="text-white text-6xl md:text-8xl font-black leading-[0.85] tracking-tighter mb-10 italic uppercase">
                    JADILAH BAGIAN <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 via-blue-600 to-red-600">DARI TIM KAMI.</span>
                </h1>
                
                <p class="text-white/70 text-xl md:text-2xl leading-relaxed max-w-2xl mb-12 font-medium border-l-4 border-red-600 pl-8">
                    Ayo jadi bagian dari tim kami dengan lingkungan kerja yang <span class="text-white font-bold">family friendly</span> dan penuh inovasi di dunia otomotif.
                </p>

                <div class="flex flex-col sm:flex-row gap-6">
                    <a href="#opportunities" class="group relative inline-flex items-center justify-center overflow-hidden rounded-2xl bg-blue-600 px-10 py-5 font-black text-white transition-all duration-300 shadow-2xl shadow-blue-600/30 hover:shadow-blue-600/50">
                        <div class="absolute inset-0 w-0 bg-red-600 transition-all duration-300 group-hover:w-full"></div>
                        <span class="relative flex items-center uppercase tracking-wider">
                            Lihat Lowongan
                            <i class="fa-solid fa-arrow-down ml-3 group-hover:translate-y-1 transition-transform"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="mb-40">
            <div class="flex flex-col md:flex-row items-end justify-between gap-8 mb-16">
                <div>
                    <div class="flex items-center gap-4 mb-4">
                        <span class="h-px w-12 bg-red-600"></span>
                        <span class="text-red-600 font-black text-xs uppercase tracking-[0.4em]">Our Great Team</span>
                    </div>
                    <h2 class="text-white text-5xl md:text-7xl font-black tracking-tighter leading-none italic uppercase">
                        MEET THE <br/>
                        <span class="text-blue-500">EXPERTS.</span>
                    </h2>
                </div>
                <p class="text-white/40 text-lg max-w-xs font-medium border-l-2 border-white/10 pl-6">
                    Dibalik setiap kesuksesan Mekar Motor, ada tim hebat yang berdedikasi tinggi.
                </p>
            </div>

            <div class="relative px-4 sm:px-0">
                <?php
                $team_query = new WP_Query(array(
                    'post_type' => 'team',
                    'posts_per_page' => 8,
                ));
                if ($team_query->have_posts()) : ?>
                    <div class="swiper-container team-swiper overflow-hidden pb-12">
                        <div class="swiper-wrapper">
                            <?php while ($team_query->have_posts()) : $team_query->the_post(); ?>
                                <div class="swiper-slide">
                                    <div class="group relative rounded-[2.5rem] overflow-hidden bg-white/[0.03] border border-white/10 hover:border-white/20 transition-all duration-700 h-[500px]">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <div class="absolute inset-0">
                                                <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-1000']); ?>
                                                <div class="absolute inset-0 bg-gradient-to-t from-[#0B1220] via-[#0B1220]/20 to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                            <div class="text-red-600 text-[10px] font-black uppercase tracking-[0.3em] mb-2 opacity-0 group-hover:opacity-100 transition-opacity delay-100">Team Member</div>
                                            <h3 class="text-white text-3xl font-black tracking-tighter mb-2 italic">
                                                <?php the_title(); ?>
                                            </h3>
                                            <div class="text-white/60 text-sm font-medium line-clamp-2 opacity-0 group-hover:opacity-100 transition-opacity delay-200">
                                                <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                                            </div>
                                            
                                            <a href="<?php the_permalink(); ?>" class="mt-6 inline-flex items-center gap-2 text-white text-xs font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity delay-300">
                                                View Profile <i class="fa-solid fa-arrow-right-long"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        
                        <!-- Custom Navigation -->
                        <div class="flex justify-center gap-4 mt-10">
                            <div class="swiper-button-prev-custom h-14 w-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-white cursor-pointer hover:bg-blue-600 hover:border-blue-600 transition-all duration-300">
                                <i class="fa-solid fa-chevron-left"></i>
                            </div>
                            <div class="swiper-button-next-custom h-14 w-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-white cursor-pointer hover:bg-blue-600 hover:border-blue-600 transition-all duration-300">
                                <i class="fa-solid fa-chevron-right"></i>
                            </div>
                        </div>
                    </div>
                <?php else : ?>
                    <div class="text-center py-20 bg-white/5 rounded-[3rem] border border-dashed border-white/10">
                        <p class="text-white/40 font-bold uppercase tracking-widest">No team members available.</p>
                    </div>
                <?php endif; wp_reset_postdata(); ?>
            </div>
        </div>

        <!-- Opportunities Section -->
        <div id="opportunities" class="mb-40">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-red-500/10 text-red-400 font-black text-[10px] uppercase tracking-[0.4em] mb-8">
                        Future Career
                    </div>
                    <h2 class="text-white text-5xl md:text-6xl font-black tracking-tighter leading-none mb-10 italic uppercase">
                        KEMBANGKAN <br/>
                        <span class="text-blue-500">SKILL KERENMU.</span>
                    </h2>
                    <p class="text-white/60 text-xl leading-relaxed font-medium mb-12">
                        Kami selalu mencari talenta-talenta kreatif yang ingin berinovasi. Meskipun posisi yang kamu cari belum tersedia, kami sangat ingin melihat portofoliomu.
                    </p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php 
                        $perks = ['Lingkungan Kreatif', 'Fasilitas Modern', 'Jenjang Karir', 'Support Team'];
                        foreach($perks as $perk): ?>
                            <div class="flex items-center gap-4 p-5 rounded-2xl bg-white/[0.03] border border-white/10 hover:border-blue-500/50 transition-all">
                                <div class="h-10 w-10 rounded-xl bg-blue-600/20 flex items-center justify-center text-blue-500">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <span class="text-white font-bold uppercase text-xs tracking-widest"><?php echo $perk; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative p-10 rounded-[3rem] bg-white/[0.03] border border-white/10 backdrop-blur-xl overflow-hidden group">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-red-600/20 rounded-full blur-[80px] -mr-20 -mt-20 group-hover:bg-red-600/40 transition-all"></div>
                        
                        <h3 class="text-white text-2xl font-black mb-8 italic uppercase tracking-tighter">We're Interested in:</h3>
                        <ul class="space-y-4">
                            <?php 
                            $positions = ['Social Media Specialist', 'Creative Talents Manager', 'Programmer', 'UI/UX Designer', 'Graphic Design', 'Copywriting'];
                            foreach($positions as $pos): ?>
                                <li class="flex items-center justify-between group/item cursor-default">
                                    <span class="text-white/60 font-bold group-hover/item:text-white transition-colors"><?php echo $pos; ?></span>
                                    <span class="h-px flex-grow mx-4 bg-white/10"></span>
                                    <i class="fa-solid fa-plus text-[10px] text-red-600"></i>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <div class="mt-12 pt-8 border-t border-white/10 text-center">
                            <p class="text-white/40 text-[10px] font-black uppercase tracking-[0.2em] mb-4">Kirim CV & Portofolio ke:</p>
                            <a href="mailto:career@yamahamekar.co.id" class="text-white font-black text-xl hover:text-blue-500 transition-colors">career@yamahamekar.co.id</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact CTA -->
        <div class="relative p-12 md:p-20 rounded-[4rem] bg-gradient-to-br from-blue-600 to-blue-800 overflow-hidden shadow-2xl shadow-blue-900/40 group">
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-red-600/20 rounded-full blur-[120px] -mr-60 -mt-60 animate-pulse"></div>
            
            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12">
                <div class="text-center lg:text-left">
                    <h2 class="text-white text-5xl md:text-6xl font-black tracking-tighter leading-none mb-6 italic uppercase">
                        MAU DISKUSI <br/>
                        <span class="text-red-500">PROJECT BARU?</span>
                    </h2>
                    <p class="text-white/80 text-xl font-medium max-w-xl">
                        Mari berkolaborasi untuk menciptakan pengalaman berkendara Yamaha yang tak terlupakan.
                    </p>
                </div>
                
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="group inline-flex items-center justify-center rounded-3xl bg-white px-12 py-6 font-black text-blue-900 hover:bg-[#0B1220] hover:text-white transition-all duration-500 shadow-xl">
                    CONTACT US
                    <i class="fa-solid fa-paper-plane ml-3 group-hover:translate-x-2 group-hover:-translate-y-2 transition-transform"></i>
                </a>
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Swiper !== 'undefined') {
        new Swiper('.team-swiper', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.swiper-button-next-custom',
                prevEl: '.swiper-button-prev-custom',
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
                1280: { slidesPerView: 4 },
            }
        });
    }
});
</script>