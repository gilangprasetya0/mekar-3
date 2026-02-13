<?php get_template_part('layouts/header'); ?>

<!-- Premium Font & Variable Definitions -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Satoshi:wght@500;700;900&family=Orbitron:wght@800;900&display=swap" rel="stylesheet">

<style>
    :root {
        --font-hero: 'Orbitron', sans-serif;
        --font-satoshi: 'Satoshi', sans-serif;
    }
    .font-hero { font-family: var(--font-hero) !important; }
    .font-satoshi { font-family: var(--font-satoshi) !important; }

    @keyframes float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-20px) scale(1.05); }
    }
    .animate-float { animation: float 10s ease-in-out infinite; }
</style>

<div class="mx-auto w-full bg-[#0B1220] overflow-x-hidden font-satoshi">
    <section class="relative min-h-screen pt-48 pb-32 overflow-hidden">
        <!-- Background Elements (Unified with Theme) -->
        <div class="absolute inset-0 z-0">
            <!-- Premium Mesh Gradient -->
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,#1D4ED8,transparent),radial-gradient(circle_at_50%_120%,#E60012,transparent)] opacity-30"></div>
            
            <!-- Animated Glow Orbs -->
            <div class="absolute top-[10%] left-[-10%] w-[800px] h-[800px] bg-blue-600/10 rounded-full blur-[160px] animate-float"></div>
            <div class="absolute bottom-[10%] right-[-10%] w-[800px] h-[800px] bg-red-600/10 rounded-full blur-[160px] animate-float" style="animation-delay: -5s"></div>
            
            <!-- Matrix/Grid Pattern -->
            <div class="absolute inset-0 opacity-[0.05]" 
                 style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.1) 1px, transparent 0); background-size: 40px 40px;"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <!-- Header Section -->
            <div class="text-center max-w-4xl mx-auto mb-24">
                <div class="inline-flex items-center gap-4 rounded-full bg-white/[0.03] backdrop-blur-2xl border border-white/[0.08] p-2 pr-8 text-white text-[10px] font-black uppercase tracking-[0.3em] mb-10 shadow-2xl group cursor-default">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-blue-800 text-white shadow-lg shadow-blue-600/30 group-hover:rotate-[360deg] transition-transform duration-1000">
                        <i class="fa-solid fa-bolt-lightning text-lg"></i>
                    </span>
                    <span class="opacity-80">Yamaha Mekar Motor Newsroom</span>
                </div>
                
                <h1 class="text-white text-7xl md:text-9xl font-black leading-[0.8] tracking-tighter mb-10 italic uppercase font-hero">
                    THE LATEST<br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 via-white to-red-500 drop-shadow-[0_0_30px_rgba(59,130,246,0.3)]">CHRONICLES.</span>
                </h1>
                
                <p class="text-white/40 text-lg font-medium max-w-2xl mx-auto leading-relaxed">
                    Stay ahead of the curve with exclusive updates, technical insights, and the latest stories from the world of Yamaha Mekar Motor.
                </p>
            </div>

            <?php if (have_posts()) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
                    <?php while (have_posts()) : the_post(); ?>
                        <article class="group relative flex flex-col h-full">
                            <!-- Card Backdrop -->
                            <div class="absolute inset-0 bg-white/[0.02] group-hover:bg-white/[0.05] backdrop-blur-3xl border border-white/[0.05] group-hover:border-blue-500/30 rounded-[3.5rem] transition-all duration-700 -z-10 shadow-2xl"></div>
                            
                            <!-- Image Container -->
                            <div class="relative h-72 m-3 rounded-[3rem] overflow-hidden">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110']); ?>
                                <?php else : ?>
                                    <div class="w-full h-full bg-gradient-to-br from-blue-900/40 to-red-900/40"></div>
                                <?php endif; ?>
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0B1220] via-[#0B1220]/20 to-transparent opacity-80 group-hover:opacity-60 transition-opacity"></div>
                                
                                <div class="absolute top-6 left-6 flex flex-col gap-2">
                                    <span class="px-5 py-2 rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 text-white text-[9px] font-black uppercase tracking-widest italic font-hero">
                                        <?php echo get_the_date('M d, Y'); ?>
                                    </span>
                                </div>
                                
                                <div class="absolute bottom-6 left-6 right-6">
                                    <div class="flex flex-wrap gap-2">
                                        <?php 
                                        $categories = get_the_category();
                                        if (!empty($categories)) :
                                            foreach($categories as $category) : ?>
                                                <span class="px-3 py-1 rounded-full bg-red-600 text-white text-[8px] font-black uppercase tracking-widest italic font-hero shadow-lg">
                                                    <?php echo esc_html($category->name); ?>
                                                </span>
                                            <?php endforeach;
                                        endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="p-10 pt-6 flex flex-col flex-grow">
                                <h2 class="text-white text-2xl lg:text-3xl font-black mb-6 font-hero italic uppercase tracking-tight leading-[0.9] group-hover:text-blue-400 transition-all duration-500">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>
                                
                                <p class="text-white/40 text-sm leading-relaxed font-medium mb-10 line-clamp-3">
                                    <?php echo wp_trim_words(get_the_excerpt(), 18); ?>
                                </p>
                                
                                <div class="mt-auto flex items-center justify-between gap-4 pt-8 border-t border-white/5">
                                    <a href="<?php the_permalink(); ?>" class="group/btn relative inline-flex items-center gap-4 text-white text-[10px] font-black uppercase tracking-[0.3em] font-hero italic transition-all duration-500">
                                        <span class="relative">
                                            Read Full Story
                                            <span class="absolute -bottom-2 left-0 w-0 h-0.5 bg-red-600 group-hover/btn:w-full transition-all duration-500"></span>
                                        </span>
                                        <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center group-hover/btn:bg-red-600 transition-colors duration-500">
                                            <i class="fa-solid fa-arrow-right-long transform group-hover/btn:translate-x-1 transition-transform"></i>
                                        </div>
                                    </a>
                                    
                                    <div class="flex -space-x-2">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-600 to-red-600 p-[1px]">
                                            <div class="w-full h-full rounded-full bg-[#0B1220] flex items-center justify-center text-[10px] text-white font-black">
                                                <?php echo strtoupper(substr(get_the_author(), 0, 1)); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <div class="mt-32 flex justify-center">
                    <?php
                    echo paginate_links(array(
                        'prev_text' => '<i class="fa-solid fa-chevron-left"></i>',
                        'next_text' => '<i class="fa-solid fa-chevron-right"></i>',
                        'type' => 'list',
                        'class' => 'pagination-premium'
                    ));
                    ?>
                </div>

                <style>
                    .pagination-premium ul { display: flex; gap: 12px; list-style: none; }
                    .pagination-premium .page-numbers {
                        width: 64px; height: 64px; display: flex; align-items: center; justify-content: center;
                        background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);
                        border-radius: 24px; color: white; font-weight: 900; font-family: 'Orbitron', sans-serif;
                        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); font-size: 16px;
                        backdrop-blur-xl;
                    }
                    .pagination-premium .page-numbers:hover:not(.current) { 
                        background: rgba(255,255,255,0.08); 
                        border-color: #1D4ED8; 
                        color: #38BDF8; 
                        transform: translateY(-5px);
                        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
                    }
                    .pagination-premium .current { 
                        background: linear-gradient(135deg, #1D4ED8, #E60012) !important; 
                        border: none !important; 
                        color: white !important; 
                        box-shadow: 0 15px 30px rgba(29, 78, 216, 0.4); 
                        transform: scale(1.1);
                    }
                </style>

            <?php else : ?>
                <div class="text-center py-32 bg-white/[0.02] backdrop-blur-3xl border border-white/[0.05] rounded-[4rem]">
                    <i class="fa-solid fa-ghost text-5xl text-white/10 mb-8"></i>
                    <p class="text-white/30 font-hero italic uppercase tracking-[0.5em] text-sm">Silence in the paddock.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php get_template_part('layouts/footer'); ?>
