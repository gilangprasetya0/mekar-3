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

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <?php if (have_posts()) : the_post(); ?>

                <!-- Main News Article -->
                <article class="relative mb-32 group">
                    <header class="mb-20 text-center">
                        <div class="inline-flex items-center gap-4 px-6 py-3 rounded-2xl bg-white/[0.03] backdrop-blur-2xl border border-white/[0.08] text-blue-400 font-black text-[10px] uppercase tracking-[0.4em] mb-12 shadow-2xl">
                            <span class="flex h-2 w-2 rounded-full bg-blue-500 shadow-[0_0_10px_#3b82f6] animate-pulse"></span>
                            INSIGHTS // <?php echo get_the_date('F j, Y'); ?>
                        </div>
                        
                        <h1 class="text-white text-6xl md:text-8xl font-black leading-[0.85] tracking-tighter mb-12 italic uppercase font-hero">
                            <?php the_title(); ?>
                        </h1>
                        
                        <div class="flex items-center justify-center gap-8">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-600 to-red-600 p-[1px]">
                                    <div class="w-full h-full rounded-full bg-[#0B1220] flex items-center justify-center text-[12px] text-white font-black">
                                        <?php echo strtoupper(substr(get_the_author(), 0, 1)); ?>
                                    </div>
                                </div>
                                <span class="text-white/40 text-[10px] font-black uppercase tracking-[0.4em]">Authored by <?php the_author(); ?></span>
                            </div>
                        </div>
                    </header>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="relative mb-24 rounded-[4rem] overflow-hidden border-[12px] border-white/[0.03] backdrop-blur-3xl shadow-[0_64px_96px_-16px_rgba(0,0,0,0.6)] group/thumb">
                            <?php the_post_thumbnail('large', ['class' => 'w-full h-auto object-cover opacity-90 group-hover:scale-105 transition-transform duration-[2s]']); ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1220] via-transparent to-transparent opacity-60"></div>
                        </div>
                    <?php endif; ?>

                    <div class="relative p-12 md:p-20 rounded-[4.5rem] bg-white/[0.02] backdrop-blur-3xl border border-white/[0.05] shadow-2xl overflow-hidden">
                        <!-- Decorative background elements -->
                        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-600/5 rounded-full blur-[120px]"></div>
                        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-red-600/5 rounded-full blur-[120px]"></div>

                        <div class="prose prose-invert prose-2xl max-w-none text-white/60 leading-[1.6] font-medium 
                                    prose-headings:font-hero prose-headings:italic prose-headings:uppercase prose-headings:tracking-tight prose-headings:text-white
                                    prose-h2:text-4xl prose-h2:mb-8 prose-h2:mt-16
                                    prose-strong:text-white prose-strong:font-black
                                    prose-a:text-blue-400 prose-a:no-underline prose-a:font-black hover:prose-a:text-red-500 transition-colors
                                    prose-blockquote:border-red-600 prose-blockquote:bg-white/[0.03] prose-blockquote:p-12 prose-blockquote:rounded-[3rem] prose-blockquote:italic prose-blockquote:text-white/80 prose-blockquote:border-l-8
                                    prose-img:rounded-[3rem] prose-img:shadow-2xl">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </article>

                <!-- Suggested News -->
                <section class="mb-40">
                    <div class="flex flex-col md:flex-row items-end justify-between gap-12 mb-20">
                        <div class="max-w-2xl text-center md:text-left">
                            <div class="inline-flex items-center gap-4 px-6 py-3 rounded-2xl bg-white/[0.03] backdrop-blur-2xl border border-white/[0.08] text-red-400 font-black text-[10px] uppercase tracking-[0.4em] mb-8">
                                <span class="flex h-2 w-2 rounded-full bg-red-500 shadow-[0_0_10px_#ef4444] animate-pulse"></span>
                                CONTINUED READING
                            </div>
                            <h2 class="text-white text-5xl md:text-6xl font-black tracking-tighter leading-[0.9] italic font-hero uppercase">
                                NEXT ON THE <br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-red-500">RADAR.</span>
                            </h2>
                        </div>
                        <a href="<?php echo esc_url(get_post_type_archive_link('news')); ?>" class="group/all relative inline-flex items-center gap-6 text-white/40 hover:text-white text-[10px] font-black uppercase tracking-[0.3em] font-hero italic transition-all duration-500">
                            VIEW FULL NEWSROOM
                            <div class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center group-hover/all:border-red-600 group-hover/all:bg-red-600 transition-all duration-500">
                                <i class="fa-solid fa-arrow-right-long transform group-hover/all:translate-x-1 transition-transform"></i>
                            </div>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                        <?php
                        $suggested_news = new WP_Query([
                            'post_type'      => 'news',
                            'posts_per_page' => 2,
                            'post__not_in'   => [get_the_ID()],
                            'orderby'        => 'date',
                            'order'          => 'DESC'
                        ]);

                        if ($suggested_news->have_posts()) :
                            while ($suggested_news->have_posts()) : $suggested_news->the_post();
                                ?>
                                <article class="group relative flex flex-col h-full">
                                    <div class="absolute inset-0 bg-white/[0.02] group-hover:bg-white/[0.05] backdrop-blur-3xl border border-white/[0.05] group-hover:border-blue-500/30 rounded-[3.5rem] transition-all duration-700 -z-10 shadow-2xl"></div>
                                    
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="relative h-56 m-3 rounded-[3rem] overflow-hidden">
                                            <a href="<?php the_permalink(); ?>" class="block h-full">
                                                <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110']); ?>
                                                <div class="absolute inset-0 bg-gradient-to-t from-[#0B1220] to-transparent opacity-60"></div>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="p-10 pt-6">
                                        <h3 class="text-white text-2xl font-black mb-8 font-hero italic uppercase tracking-tight leading-[1] group-hover:text-blue-400 transition-all duration-500 line-clamp-2">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_title(); ?>
                                            </a>
                                        </h3>
                                        <a href="<?php the_permalink(); ?>" class="group/btn relative inline-flex items-center gap-4 text-white text-[9px] font-black uppercase tracking-[0.3em] font-hero italic transition-all duration-500">
                                            READ STORY
                                            <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center group-hover/btn:bg-red-600 transition-colors duration-500">
                                                <i class="fa-solid fa-arrow-right-long transform group-hover/btn:translate-x-1 transition-transform"></i>
                                            </div>
                                        </a>
                                    </div>
                                </article>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </section>

                <!-- Comments Section -->
                <section class="relative p-12 md:p-20 rounded-[4.5rem] bg-white/[0.02] backdrop-blur-3xl border border-white/[0.05] shadow-2xl overflow-hidden mb-32">
                    <div class="absolute -top-40 -right-40 w-96 h-96 bg-red-600/5 rounded-full blur-[120px]"></div>
                    
                    <h2 class="text-white text-4xl font-black mb-16 font-hero italic uppercase tracking-tight">
                        JOIN THE <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-white">CONVERSATION.</span>
                    </h2>
                    
                    <div class="premium-comments">
                        <?php
                        if (comments_open() || get_comments_number()) {
                            comments_template();
                        } else {
                            echo '<p class="text-white/20 italic text-sm tracking-widest uppercase font-hero">Transmission ended. Comments are closed.</p>';
                        }
                        ?>
                    </div>
                </section>

                <style>
                    .premium-comments #reply-title { display: none; }
                    .premium-comments .comment-form { display: grid; grid-template-cols: 1fr 1fr; gap: 24px; }
                    .premium-comments .comment-form-comment { grid-column: span 2; }
                    .premium-comments .comment-form-author, .premium-comments .comment-form-email { grid-column: span 1; }
                    
                    .premium-comments input, .premium-comments textarea {
                        width: 100% !important;
                        background: rgba(255,255,255,0.03) !important;
                        border: 1px solid rgba(255,255,255,0.05) !important;
                        border-radius: 24px !important;
                        padding: 24px !important;
                        color: white !important;
                        font-family: 'Satoshi', sans-serif !important;
                        font-weight: 700 !important;
                        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
                        backdrop-blur-xl !important;
                    }
                    .premium-comments input:focus, .premium-comments textarea:focus {
                        background: rgba(255,255,255,0.08) !important;
                        border-color: #1D4ED8 !important;
                        outline: none !important;
                        box-shadow: 0 0 40px rgba(29, 78, 216, 0.2) !important;
                        transform: translateY(-2px);
                    }
                    .premium-comments .form-submit { grid-column: span 2; margin-top: 20px; }
                    .premium-comments .submit {
                        background: linear-gradient(135deg, #D01F26, #991b1b) !important;
                        color: white !important;
                        font-family: 'Orbitron', sans-serif !important;
                        font-weight: 900 !important;
                        text-transform: uppercase !important;
                        letter-spacing: 0.3em !important;
                        font-style: italic !important;
                        border-radius: 2.5rem !important;
                        padding: 1.8rem 4rem !important;
                        cursor: pointer !important;
                        border: none !important;
                        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
                        font-size: 11px !important;
                        box-shadow: 0 10px 30px rgba(208, 31, 38, 0.3) !important;
                    }
                    .premium-comments .submit:hover {
                        transform: translateY(-5px) scale(1.02) !important;
                        box-shadow: 0 20px 40px rgba(208, 31, 38, 0.5) !important;
                        filter: brightness(1.1);
                    }

                    @media (max-width: 768px) {
                        .premium-comments .comment-form-author, .premium-comments .comment-form-email { grid-column: span 2; }
                    }
                </style>

                <!-- Back Navigation -->
                <div class="flex justify-center">
                    <a href="<?php echo esc_url(get_post_type_archive_link('news')); ?>" 
                       class="group inline-flex items-center gap-6 px-16 py-8 rounded-[2.5rem] bg-white/[0.03] backdrop-blur-2xl border border-white/10 text-white font-black text-[10px] uppercase tracking-[0.3em] font-hero italic hover:bg-white hover:text-blue-900 transition-all duration-700 shadow-2xl hover:-translate-y-2">
                        <i class="fa-solid fa-arrow-left-long transform group-hover:-translate-x-2 transition-transform"></i>
                        RETURN TO NEWSROOM
                    </a>
                </div>

            <?php endif; ?>
        </div>
    </section>
</div>

<?php get_template_part('layouts/footer'); ?>
