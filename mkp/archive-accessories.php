<?php
/**
 * Template Name: Accessories Page
 * Template Post Type: page
 */

get_template_part('layouts/header');
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Satoshi:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@800&display=swap" rel="stylesheet">

<style>
  :root {
    --mk-navy: #071A3D;
    --mk-slate: #0F172A;
    --mk-white: #FFFFFF;
    --mk-bg: #F8FAFC;
    --mk-border: #E2E8F0;
    --mk-blue: #2563EB;
    --mk-blue-light: #3B82F6;
    --mk-accent: #1E40AF;
    --mk-radius: 20px;
    --mk-radius-card: 16px;
    --mk-shadow: 0 10px 30px rgba(2, 6, 23, .08);
    --mk-shadow-hover: 0 20px 40px rgba(2, 6, 23, .12);
    --mk-shadow-soft: 0 4px 20px rgba(2, 6, 23, .05);
    --mk-blur: 12px;
    --mk-header-offset: 88px;
    --mk-transition: all 0.24s cubic-bezier(0.4, 0, 0.2, 1);
    --mk-transition-fast: all 0.16s cubic-bezier(0.4, 0, 0.2, 1);
    --font-heading: "Satoshi", system-ui, sans-serif;
    --font-body: "Inter", system-ui, sans-serif;
    --font-hero: "Orbitron", system-ui, sans-serif;
    
    /* Yamaha Brand Colors */
    --yamaha-blue: #0033A0;
    --yamaha-blue-light: #0066CC;
    --yamaha-blue-dark: #002070;
    --yamaha-red: #E60012;
    --yamaha-silver: #C0C0C0;
    --yamaha-gradient: linear-gradient(135deg, #0033A0 0%, #0066CC 50%, #002070 100%);
    --yamaha-gradient-subtle: linear-gradient(135deg, rgba(0, 51, 160, 0.05) 0%, rgba(0, 102, 204, 0.08) 50%, rgba(0, 32, 112, 0.05) 100%);
    
    /* Enhanced Card Variables */
    --card-shadow-rest: 0 4px 20px rgba(0, 51, 160, 0.08), 0 1px 3px rgba(0, 0, 0, 0.1);
    --card-shadow-hover: 0 20px 40px rgba(0, 51, 160, 0.15), 0 8px 16px rgba(0, 0, 0, 0.1);
    --card-shadow-active: 0 8px 24px rgba(0, 51, 160, 0.2), 0 4px 8px rgba(0, 0, 0, 0.15);
    --card-border-rest: rgba(0, 51, 160, 0.1);
    --card-border-hover: rgba(0, 51, 160, 0.3);
    --card-transform-hover: translateY(-8px) scale(1.02);
  }

  body {
    background: var(--mk-bg);
    color: var(--mk-slate);
    font-family: var(--font-body);
    overflow-x: hidden;
  }

  .mk-shell {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px 64px;
  }

  /* Hero */
  .mk-hero {
    position: relative;
    padding: 40px 0 32px;
    overflow: hidden;
    margin-bottom: 32px;
  }

  .mk-hero__bg {
    position: absolute;
    inset: 0;
    background:
      radial-gradient(900px 420px at 22% 20%, rgba(37, 99, 235, .22), transparent),
      radial-gradient(840px 420px at 88% 18%, rgba(225, 29, 72, .16), transparent),
      linear-gradient(135deg, var(--mk-navy), var(--mk-slate));
    animation: heroGradient 12s ease-in-out infinite alternate;
  }

  @keyframes heroGradient {
    0% {
      background:
        radial-gradient(900px 420px at 22% 20%, rgba(37, 99, 235, .22), transparent),
        radial-gradient(840px 420px at 88% 18%, rgba(225, 29, 72, .16), transparent),
        linear-gradient(135deg, var(--mk-navy), var(--mk-slate));
    }
    100% {
      background:
        radial-gradient(920px 440px at 27% 25%, rgba(37, 99, 235, .26), transparent),
        radial-gradient(860px 440px at 85% 22%, rgba(225, 29, 72, .20), transparent),
        linear-gradient(145deg, var(--mk-navy), var(--mk-slate));
    }
  }

  .mk-hero__bg img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: .12;
    filter: saturate(1.05) contrast(1.06);
  }

  .mk-hero__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(7, 26, 61, .18), rgba(15, 23, 42, .82));
  }

  .mk-hero__content {
    position: relative;
    z-index: 1;
    padding: 24px 0;
  }

  .mk-hero__card {
    max-width: 960px;
    border-radius: var(--mk-radius);
    background: rgba(255, 255, 255, .88);
    border: 1px solid rgba(226, 232, 240, .9);
    box-shadow: var(--mk-shadow), 0 0 0 1px rgba(255, 255, 255, .5);
    backdrop-filter: blur(var(--mk-blur));
    padding: 32px 36px;
    position: relative;
    overflow: hidden;
  }

  .mk-hero__card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .7), transparent);
    animation: shimmer 3s ease-in-out infinite;
  }

  @keyframes shimmer {
    0%, 100% { opacity: 0; transform: translateX(-100%); }
    50% { opacity: 1; transform: translateX(100%); }
  }

  .mk-hero__title {
    font-family: var(--font-hero);
    color: var(--mk-navy);
    font-weight: 800;
    letter-spacing: .8px;
    font-size: clamp(28px, 3.2vw, 44px);
    line-height: 1.05;
    margin: 0;
    text-transform: uppercase;
    background: linear-gradient(135deg, var(--mk-navy) 0%, var(--mk-accent) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 2px 4px rgba(7, 26, 61, .12));
  }

  .mk-hero__subtitle {
    margin: 12px 0 0;
    color: rgba(15, 23, 42, .84);
    font-size: clamp(15px, 1.4vw, 19px);
    letter-spacing: .3px;
    font-weight: 500;
    line-height: 1.42;
  }

  /* Filter Panel */
  .mk-filter {
    position: sticky;
    top: var(--mk-header-offset)ar(--mk-header-offset);
    z-index: 40;
    margin: 0 auto 16px;
  }
  
  /* Responsive margin for mobile */
  @media (max-width: 768px) {
    .mk-filter {
      margin: 0 auto 12px;
    }
  }

  .mk-filter__panel {
    border-radius: var(--mk-radius);
    background: rgba(255, 255, 255, .92);
    border: 1px solid var(--mk-border);
    box-shadow: var(--mk-shadow-soft), 0 0 0 1px rgba(255, 255, 255, .6);
    backdrop-filter: blur(var(--mk-blur));
    padding: 20px 24px;
    position: relative;
    overflow: hidden;
  }

  .mk-filter__panel::before {
    content: '';
    position: absolute;
    left: -1px;
    top: -1px;
    bottom: -1px;
    width: 6px;
    background: linear-gradient(180deg, var(--mk-blue), rgba(37, 99, 235, .15));
    opacity: .95;
  }

  .mk-filter__form {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    align-items: end;
  }

  .mk-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 260px;
    flex: 1 1 260px;
  }

  /* Enhanced Yamaha Product Cards */
  .product-card {
    border-radius: var(--mk-radius-card);
    border: 1px solid var(--card-border-rest);
    box-shadow: var(--card-shadow-rest);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    background: var(--mk-white);
    transform-origin: center;
    will-change: transform, box-shadow;
  }

  /* Premium gradient overlay */
  .product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--yamaha-gradient-subtle);
    opacity: 0;
    transition: opacity 0.4s ease;
    pointer-events: none;
    z-index: 1;
  }

  .product-card:hover {
    transform: var(--card-transform-hover);
    border-color: var(--card-border-hover);
    box-shadow: var(--card-shadow-hover);
  }

  .product-card:hover::before {
    opacity: 1;
  }

  /* Enhanced image container with Yamaha blue accent */
  .product-card .relative.h-48 {
    height: 200px !important;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(0, 51, 160, 0.08), rgba(0, 102, 204, 0.04));
    position: relative;
  }

  /* Image zoom effect on hover */
  .product-card .relative.h-48 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), filter 0.3s ease;
  }

  .product-card:hover .relative.h-48 img {
    transform: scale(1.08);
    filter: brightness(1.05) saturate(1.1);
  }

  /* Product status badges */
  .product-card .product-badges {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 3;
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .product-card .badge {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    backdrop-filter: blur(8px);
    animation: badgeFloat 3s ease-in-out infinite;
  }

  .product-card .badge-best-seller {
    background: linear-gradient(135deg, rgba(230, 0, 18, 0.9), rgba(230, 0, 18, 0.8));
    color: white;
    box-shadow: 0 2px 8px rgba(230, 0, 18, 0.3);
  }

  .product-card .badge-new {
    background: linear-gradient(135deg, rgba(0, 51, 160, 0.9), rgba(0, 102, 204, 0.8));
    color: white;
    box-shadow: 0 2px 8px rgba(0, 51, 160, 0.3);
  }

  @keyframes badgeFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-2px); }
  }

  /* Enhanced card content area */
  .product-card .p-5 {
    padding: 20px !important;
    display: flex;
    flex-direction: column;
    height: 100%;
    position: relative;
    z-index: 2;
  }

  /* Product title with enhanced typography */
  .product-card h3 {
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 14px;
    line-height: 1.4;
    margin-bottom: 12px;
    color: var(--yamaha-blue-dark);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 40px;
    transition: color 0.2s ease;
  }

  .product-card:hover h3 {
    color: var(--yamaha-blue);
  }

  /* Price section with enhanced hierarchy */
  .product-card .p-5 > div {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: auto;
  }

  .product-card .p-5 .flex.items-center.justify-between {
    align-items: flex-end;
    gap: 12px;
  }

  /* "Harga Mulai" label */
  .product-card p.text-xs.text-gray-600.uppercase {
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 10px;
    letter-spacing: 0.8px;
    color: rgba(0, 51, 160, 0.7);
    text-transform: uppercase;
    margin-bottom: 4px;
  }

  /* Enhanced price display */
  .product-card p.text-xl.font-bold.text-blue-600 {
    color: var(--yamaha-blue);
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 18px;
    line-height: 1.2;
    margin: 0;
    position: relative;
  }

  /* Price accent underline */
  .product-card p.text-xl.font-bold.text-blue-600::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--yamaha-gradient);
    transition: width 0.3s ease;
  }

  .product-card:hover p.text-xl.font-bold.text-blue-600::after {
    width: 100%;
  }

  /* Enhanced button with Yamaha branding */
  .product-card span.px-4.py-2.bg-blue-600,
  .product-card a.px-5.py-2.5 {
    background: var(--yamaha-gradient);
    border-radius: 999px;
    padding: 10px 20px;
    font-size: 12px;
    font-weight: 700;
    font-family: var(--font-heading);
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: white;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    white-space: nowrap;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 51, 160, 0.3);
  }

  /* Responsive button adjustments */
  @media (max-width: 768px) {
    #product-grid .product-card a.ml-4 {
      display: none !important;
    }
  }

  /* Button ripple effect */
  .product-card span.px-4.py-2.bg-blue-600::before,
  .product-card a.px-5.py-2.5::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s ease, height 0.6s ease;
  }

  .product-card span.px-4.py-2.bg-blue-600:hover::before,
  .product-card a.px-5.py-2.5:hover::before {
    width: 300px;
    height: 300px;
  }

  .product-card span.px-4.py-2.bg-blue-600:hover,
  .product-card a.px-5.py-2.5:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 51, 160, 0.4);
    filter: brightness(1.1);
  }

  .product-card span.px-4.py-2.bg-blue-600:active,
  .product-card a.px-5.py-2.5:active {
    transform: translateY(0) scale(0.98);
    box-shadow: 0 4px 12px rgba(0, 51, 160, 0.3);
  }

  /* Entrance animation for cards */
  /* 
  @keyframes cardEntrance {
    0% {
      opacity: 0;
      transform: translateY(30px) scale(0.95);
    }
    100% {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  .product-card {
    animation: cardEntrance 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
  }
  
  .product-card:nth-child(1) { animation-delay: 0.1s; }
  .product-card:nth-child(2) { animation-delay: 0.2s; }
  .product-card:nth-child(3) { animation-delay: 0.3s; }
  .product-card:nth-child(4) { animation-delay: 0.4s; }
  .product-card:nth-child(5) { animation-delay: 0.5s; }
  .product-card:nth-child(6) { animation-delay: 0.6s; }
  .product-card:nth-child(7) { animation-delay: 0.7s; }
  .product-card:nth-child(8) { animation-delay: 0.8s; }
  */

  /* Responsive Card Adjustments */
  @media (max-width: 640px) {
    .product-card {
      border-radius: 16px;
      transition: all 0.3s ease;
    }
    
    .product-card:hover {
      transform: translateY(-4px);
    }
    
    .product-card .p-6 {
      padding: 20px;
    }
    
    .product-card .text-xl {
      font-size: 18px;
    }
    
    .product-card .text-2xl {
      font-size: 20px;
    }
    
    .product-card .aspect-square {
      aspect-ratio: 4/3;
    }

    .product-card .absolute.top-3.right-3 span {
      font-size: 10px;
      padding: 4px 8px;
    }
  }

  @media (min-width: 641px) and (max-width: 767px) {
    .product-card .aspect-square {
      aspect-ratio: 1/1;
    }
  }

  /* Button Responsive Styles */
  @media (max-width: 480px) {
    .product-card .gap-2 {
      gap: 8px;
    }
    
    .product-card .py-3 {
      padding-top: 12px;
      padding-bottom: 12px;
    }
    
    .product-card .px-6 {
      padding-left: 20px;
      padding-right: 20px;
    }
    
    .product-card .w-5 {
      width: 20px;
      height: 20px;
    }
    
    .product-card .w-4 {
      width: 16px;
      height: 16px;
    }

    .product-card a[href] span {
      font-size: 14px;
    }
  }

  /* Typography Responsive */
  @media (max-width: 768px) {
    .product-card .font-bold {
      font-weight: 700;
    }
    
    .product-card .leading-tight {
      line-height: 1.25;
    }

    .product-card .text-xs {
      font-size: 11px;
    }
  }

  /* Accessibility Improvements */
  .product-card:focus-within {
    outline: 3px solid var(--yamaha-blue);
    outline-offset: 2px;
    border-radius: var(--mk-radius-card);
  }

  .product-card a:focus {
    outline: none;
    position: relative;
  }

  .product-card a:focus::after {
    content: '';
    position: absolute;
    inset: -2px;
    border: 2px solid var(--yamaha-blue);
    border-radius: inherit;
    z-index: 10;
  }

  /* Enhanced button focus states */
  .product-card span.px-4.py-2.bg-blue-600:focus,
  .product-card a.px-5.py-2.5:focus {
    outline: 3px solid var(--yamaha-blue);
    outline-offset: 2px;
    box-shadow: 0 0 0 6px rgba(0, 51, 160, 0.2);
  }

  /* Badge accessibility */
  .product-card .badge {
    position: relative;
  }

  .product-card .badge:focus {
    outline: 2px solid var(--yamaha-blue);
    outline-offset: 1px;
  }

  /* High contrast mode support */
  @media (prefers-contrast: high) {
    .product-card {
      border-width: 2px;
      border-color: var(--yamaha-blue);
    }
    
    .product-card:hover {
      border-color: var(--yamaha-blue-dark);
    }

    .product-card .badge-best-seller {
      background: #000;
      color: #fff;
      border: 2px solid #fff;
    }

    .product-card .badge-new {
      background: #000;
      color: #fff;
      border: 2px solid #fff;
    }

    .product-card p.text-xl.font-bold.text-blue-600 {
      color: #000;
    }

    .product-card h3 {
      color: #000;
    }
  }

  /* Reduced motion support */
  @media (prefers-reduced-motion: reduce) {
    .product-card,
    .product-card *,
    .product-card::before,
    .product-card::after {
      transition: none !important;
      animation: none !important;
    }
    
    .product-card:hover {
      transform: none !important;
    }

    .product-card .relative.h-48 img {
      transform: none !important;
    }

    .product-card .badge {
      animation: none !important;
    }

    .product-card span.px-4.py-2.bg-blue-600:hover {
      transform: none !important;
    }
  }

  /* Screen reader only content */
  .sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
  }

  /* Loading state accessibility */
  .product-card.is-loading {
    pointer-events: none;
    opacity: 0.7;
  }

  .product-card.is-loading::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, 0.9);
    z-index: 20;
  }

  .product-card.is-loading::after {
    content: 'Memuat...';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-family: var(--font-body);
    font-weight: 600;
    color: var(--yamaha-blue);
    z-index: 21;
  }

  .mk-empty-state {
    text-align: center;
    padding: 64px 24px;
    color: rgba(15, 23, 42, .6);
    font-family: var(--font-body);
    font-size: 16px;
    font-weight: 500;
  }

  .mk-empty-state .animate-spin {
    display: inline-block;
    margin-bottom: 16px;
  }

  @media (max-width: 768px) {
    .mk-field {
      min-width: auto;
      flex: 1 1 auto;
    }
    
    .custom-select {
      padding: 12px 40px 12px 12px;
      font-size: 14px;
    }
  }

  .mk-label {
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 12px;
    letter-spacing: .2px;
    color: rgba(15, 23, 42, .78);
    text-transform: uppercase;
  }

  .custom-select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%232563EB' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.6' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
    background-position: right 14px center;
    background-repeat: no-repeat;
    background-size: 18px;
    padding: 10px 44px 10px 14px;
    appearance: none;
    border: 1px solid var(--mk-border);
    border-radius: 14px;
    font-family: var(--font-heading);
    font-weight: 600;
    color: var(--mk-slate);
    background-color: var(--mk-white);
    transition: var(--mk-transition-fast);
    width: 100%;
  }

  .custom-select:focus {
    outline: none;
    border-color: var(--mk-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
  }

  /* Subcategory Chips */
  .acc-mk-subcats {
    margin-top: 16px;
    display: flex;
    gap: 12px;
    align-items: center;
    overflow-x: auto;
    padding: 4px 4px 12px;
    scroll-snap-type: x mandatory;
    -ms-overflow-style: none;
    scrollbar-width: none;
  }

  .acc-mk-subcats::-webkit-scrollbar { display: none; }

  .acc-mk-chip {
    scroll-snap-align: start;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 48px;
    padding: 12px 20px;
    border-radius: 999px;
    border: 2px solid var(--mk-border);
    background: var(--mk-white);
    color: rgba(15, 23, 42, .88);
    text-decoration: none;
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 13px;
    letter-spacing: .2px;
    transition: var(--mk-transition-fast);
    user-select: none;
    -webkit-tap-highlight-color: transparent;
    white-space: nowrap;
    position: relative;
    overflow: hidden;
    cursor: pointer;
  }

  .acc-mk-chip::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(37, 99, 235, .08);
    transform: translate(-50%, -50%);
    transition: width 0.4s ease, height 0.4s ease;
    z-index: 0;
  }

  .acc-mk-chip > span {
    position: relative;
    z-index: 1;
  }

  .acc-mk-chip:hover:not(.is-active) {
    transform: translateY(-2px) scale(1.03);
    border-color: var(--mk-blue);
    box-shadow: 0 8px 24px rgba(37, 99, 235, .18), 0 0 0 1px rgba(37, 99, 235, .1);
    background: var(--mk-white);
  }

  .acc-mk-chip:hover:not(.is-active)::before {
    width: 100%;
    height: 100%;
  }

  .acc-mk-chip.is-active {
    background: linear-gradient(135deg, #dbeafe, #eff6ff);
    border-color: var(--mk-blue);
    box-shadow: 0 8px 24px rgba(37, 99, 235, .25), 0 0 0 2px rgba(37, 99, 235, .2);
    color: var(--mk-navy);
    transform: scale(1.05);
    font-weight: 700;
  }

  .acc-mk-chip.is-active::before {
    display: none;
  }

  .acc-mk-chip.is-loading {
    pointer-events: none;
    opacity: .75;
  }

  .acc-mk-chip.is-loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 16px;
    height: 16px;
    margin: -8px 0 0 -8px;
    border: 2px solid transparent;
    border-top-color: var(--mk-blue);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
  }

  @keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }

  /* Subcategory Chips */
  .mk-subcats {
    margin-top: 16px;
    display: flex;
    gap: 12px;
    align-items: center;
    overflow-x: auto;
    padding: 4px 4px 12px;
    scroll-snap-type: x mandatory;
    -ms-overflow-style: none;
    scrollbar-width: none;
  }

  .mk-subcats::-webkit-scrollbar { display: none; }

  .mk-chip {
    scroll-snap-align: start;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 48px;
    padding: 12px 20px;
    border-radius: 999px;
    border: 2px solid var(--mk-border);
    background: var(--mk-white);
    color: rgba(15, 23, 42, .88);
    text-decoration: none;
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 13px;
    letter-spacing: .2px;
    transition: var(--mk-transition-fast);
    user-select: none;
    -webkit-tap-highlight-color: transparent;
    white-space: nowrap;
    position: relative;
    overflow: hidden;
    cursor: pointer;
  }

  .mk-chip::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(37, 99, 235, .08);
    transform: translate(-50%, -50%);
    transition: width 0.4s ease, height 0.4s ease;
    z-index: 0;
  }

  .mk-chip > span {
    position: relative;
    z-index: 1;
  }

  .mk-chip:hover:not(.is-active) {
    transform: translateY(-2px) scale(1.03);
    border-color: var(--mk-blue);
    box-shadow: 0 8px 24px rgba(37, 99, 235, .18), 0 0 0 1px rgba(37, 99, 235, .1);
    background: var(--mk-white);
  }

  .mk-chip:hover:not(.is-active)::before {
    width: 100%;
    height: 100%;
  }

  .mk-chip.is-active {
    background: linear-gradient(135deg, #dbeafe, #eff6ff);
    border-color: var(--mk-blue);
    box-shadow: 0 8px 24px rgba(37, 99, 235, .25), 0 0 0 2px rgba(37, 99, 235, .2);
    color: var(--mk-navy);
    transform: scale(1.05);
    font-weight: 700;
  }

  .mk-chip.is-active::before {
    display: none;
  }

  .mk-chip.is-loading {
    pointer-events: none;
    opacity: .75;
  }

  .mk-chip.is-loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 16px;
    height: 16px;
    margin: -8px 0 0 -8px;
    border: 2px solid transparent;
    border-top-color: var(--mk-blue);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
  }

  @keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }

  /* Product Grid Layout - Consolidated System */
  #product-grid-container {
    transition: opacity 0.2s ease;
  }

  /* Apply grid styles directly to product container */
  #product-grid-container > section,
  #product-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    padding: 8px 0 24px;
  }

  /* Responsive Grid Breakpoints */
  @media (min-width: 640px) {
    #product-grid-container > section,
    #product-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
  }

  @media (min-width: 768px) {
    #product-grid-container > section,
    #product-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }
  }

  @media (min-width: 1024px) {
    #product-grid-container > section,
    #product-grid {
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
    }
  }

  @media (min-width: 1280px) {
    #product-grid-container > section,
    #product-grid {
      grid-template-columns: repeat(4, 1fr);
      gap: 32px;
    }
  }

  .product-card {
    border-radius: var(--mk-radius-card);
    border: 1px solid var(--mk-border);
    box-shadow: var(--mk-shadow-soft);
    transition: var(--mk-transition);
    position: relative;
    overflow: hidden;
    background: var(--mk-white);
  }

  .product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent);
    opacity: 0;
    transition: var(--mk-transition);
    pointer-events: none;
  }

  .product-card:hover {
    transform: translateY(-6px) scale(1.02);
    border-color: rgba(37, 99, 235, .4);
    box-shadow: var(--mk-shadow-hover), 0 0 0 1px rgba(37, 99, 235, .1);
  }

  .product-card:hover::before {
    opacity: 1;
  }

  /* Enhanced image container with Yamaha blue accent */
  .product-card .relative.h-48 {
    height: 200px !important;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(0, 51, 160, 0.08), rgba(0, 102, 204, 0.04));
    position: relative;
  }

  /* Image zoom effect on hover */
  .product-card .relative.h-48 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), filter 0.3s ease;
  }

  .product-card:hover .relative.h-48 img {
    transform: scale(1.08);
    filter: brightness(1.05) saturate(1.1);
  }

  /* Empty states */
  .mk-empty-state {
    text-align: center;
    padding: 48px 24px;
    color: #64748b;
    font-size: 16px;
    line-height: 1.5;
  }

  /* Enhanced Responsive Design for Yamaha Cards */
  @media (max-width: 768px) {
    .mk-shell { padding-bottom: 56px; }
    .mk-hero { padding: 32px 0 24px; margin-bottom: 24px; }
    .mk-hero__card { padding: 24px 20px; }
    .mk-filter { margin: 0 auto 24px; }
    .mk-filter__form { flex-direction: column; align-items: stretch; }
    .mk-field { min-width: auto; }
    .mk-filter__panel { padding: 16px 20px; }
    .mk-chip { min-height: 44px; padding: 10px 16px; font-size: 12px; }
    .mk-chip.is-active { transform: scale(1.03); }

    /* Enhanced mobile card styles */
    .product-card {
      border-radius: 14px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .product-card:hover {
      transform: translateY(-4px) scale(1.01);
    }

    .product-card .relative.h-48 {
      height: 160px !important;
    }

    .product-card .p-5 {
      padding: 16px !important;
    }

    .product-card h3 {
      font-size: 12px;
      line-height: 1.3;
      margin-bottom: 8px;
      min-height: 32px;
    }

    .product-card p.text-xs.text-gray-600.uppercase {
      font-size: 9px;
      margin-bottom: 3px;
    }

    .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 14px;
      line-height: 1.2;
    }

    .product-card span.px-4.py-2.bg-blue-600 {
      padding: 8px 16px;
      font-size: 11px;
    }
    
    #product-grid .product-card a.ml-4 {
      display: none !important;
    }

    /* Mobile badge adjustments */
    .product-card .product-badges {
      top: 8px;
      left: 8px;
      gap: 4px;
    }

    .product-card .badge {
      padding: 3px 6px;
      font-size: 8px;
      border-radius: 4px;
    }

    /* Mobile Yamaha logo */
    .product-card::after {
      width: 18px;
      height: 18px;
      top: 8px;
      right: 8px;
    }
  }

  @media (max-width: 640px) {
    .mk-filter { margin: 0 auto 20px; }
    .mk-filter__panel { padding: 14px 16px; }

    /* Extra small mobile optimizations */
    .product-card {
      border-radius: 12px;
    }

    .product-card:hover {
      transform: translateY(-3px) scale(1.005);
    }

    .product-card .relative.h-48 {
      height: 140px !important;
    }

    .product-card .p-5 {
      padding: 12px !important;
    }

    .product-card h3 {
      font-size: 11px;
      line-height: 1.25;
      margin-bottom: 6px;
      min-height: 28px;
    }

    .product-card p.text-xs.text-gray-600.uppercase {
      font-size: 8px;
      margin-bottom: 2px;
    }

    .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 13px;
      line-height: 1.15;
    }

    .product-card span.px-4.py-2.bg-blue-600 {
      padding: 6px 12px;
      font-size: 10px;
    }
    
    .product-card a.px-5.py-2.5 {
      display: none;
    }

    /* Extra small mobile badge adjustments */
    .product-card .product-badges {
      top: 6px;
      left: 6px;
      gap: 3px;
    }

    .product-card .badge {
      padding: 2px 5px;
      font-size: 7px;
      border-radius: 3px;
    }

    /* Extra small mobile Yamaha logo */
    .product-card::after {
      width: 16px;
      height: 16px;
      top: 6px;
      right: 6px;
    }
  }

  /* Large desktop optimizations */
  @media (min-width: 1024px) {
    .product-card:hover {
      transform: var(--card-transform-hover);
    }

    .product-card .relative.h-48 {
      height: 220px !important;
    }

    .product-card h3 {
      font-size: 15px;
      min-height: 42px;
    }

    .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 19px;
    }

    .product-card span.px-4.py-2.bg-blue-600,
    .product-card a.px-5.py-2.5 {
      padding: 12px 24px;
      font-size: 13px;
    }
  }

  /* Extra large desktop optimizations */
  @media (min-width: 1280px) {
    .product-card .relative.h-48 {
      height: 240px !important;
    }

    .product-card h3 {
      font-size: 16px;
      min-height: 44px;
    }

    .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 20px;
    }
  }
</style>

<section class="mk-hero">
  <div class="mk-hero__bg">
    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.png'); ?>" alt="Yamaha Accessories Background">
  </div>
  <div class="mk-hero__overlay"></div>
  <div class="mk-shell mk-hero__content">
    <div class="mk-hero__card">
      <h1 class="mk-hero__title">Accessories Original Yamaha</h1>
      <p class="mk-hero__subtitle">Kualitas terbaik. Style premium. Perlindungan maksimal.</p>
    </div>
  </div>
</section>

<div id="primary" class="content-area">
  <main id="main" class="site-main">
    <div class="mk-shell">

      <?php
      $kategori_terms = get_terms([
          'taxonomy' => 'kategori_accessories',
          'hide_empty' => false,
          'fields' => 'all'
      ]);
      $subkategori_terms = get_terms([
          'taxonomy' => 'subkategori_accessories',
          'hide_empty' => false,
          'fields' => 'all'
      ]);

      $valid_kategori_slugs = wp_list_pluck($kategori_terms, 'slug');
      $valid_subkategori_slugs = wp_list_pluck($subkategori_terms, 'slug');

      $has_kategori_param = !empty($_GET['kategori_accessories']);
      $has_subkategori_param = !empty($_GET['subkategori_accessories']);

      if (!$has_kategori_param && !$has_subkategori_param) {
          $best_kategori = '';
          $max_count = 0;

          foreach ($kategori_terms as $kat) {
              $query = new WP_Query([
                  'post_type' => 'accessories',
                  'posts_per_page' => -1,
                  'fields' => 'ids',
                  'no_found_rows' => false,
                  'update_post_meta_cache' => false,
                  'update_post_term_cache' => false,
                  'tax_query' => [
                      ['taxonomy' => 'kategori_accessories', 'field' => 'slug', 'terms' => [$kat->slug]]
                  ]
              ]);
              $total = $query->found_posts;

              if ($total > $max_count) {
                  $max_count = $total;
                  $best_kategori = $kat->slug;
              }
          }

          $current_kategori = $best_kategori ?: (!empty($valid_kategori_slugs) ? $valid_kategori_slugs[0] : '');
          $current_subkategori = ''; 
      } else {
          $current_kategori = ($has_kategori_param && in_array($_GET['kategori_accessories'], $valid_kategori_slugs))
              ? sanitize_text_field($_GET['kategori_accessories'])
              : '';

          $current_subkategori = ($has_subkategori_param && in_array($_GET['subkategori_accessories'], $valid_subkategori_slugs))
              ? sanitize_text_field($_GET['subkategori_accessories'])
              : '';
      }

      $show_products = !empty($current_kategori);
      ?>

      <div class="mk-filter">
        <div class="mk-filter__panel">
          <form class="mk-filter__form" role="search" aria-label="Filter accessories by category">
            <div class="mk-field">
              <label for="kategori-select" class="mk-label">Jenis</label>
              <select id="kategori-select" class="custom-select" aria-label="Pilih kategori accessories">
                <?php foreach ($kategori_terms as $term): ?>
                  <option value="<?php echo esc_attr($term->slug); ?>" 
                          <?php selected($current_kategori, $term->slug); ?>
                          data-url="<?php echo esc_url(add_query_arg([
                            'kategori_accessories' => $term->slug,
                            'subkategori_accessories' => $current_subkategori ?: ($valid_subkategori_slugs[0] ?? '')
                          ], site_url('/accessories/'))); ?>">
                    <?php echo esc_html($term->name); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </form>

          <?php
          $relevant_subkategories = [];
          if (!empty($current_kategori)) {
              foreach ($subkategori_terms as $sub) {
                  $has_items = get_posts([
                      'post_type' => 'accessories',
                      'posts_per_page' => 1,
                      'fields' => 'ids',
                      'tax_query' => [
                          'relation' => 'AND',
                          ['taxonomy' => 'kategori_accessories', 'field' => 'slug', 'terms' => $current_kategori],
                          ['taxonomy' => 'subkategori_accessories', 'field' => 'slug', 'terms' => $sub->slug]
                      ]
                  ]);
                  if ($has_items) {
                      $relevant_subkategories[] = $sub;
                  }
              }
          }
          ?>

          <?php if (!empty($relevant_subkategories)): ?>
            <div class="acc-mk-subcats" id="acc-subkategori-container" role="tablist" aria-label="Subkategori accessories">
              <button class="acc-mk-chip <?php echo empty($current_subkategori) ? 'is-active' : ''; ?>" 
                      data-acc-subkategori="" 
                      role="tab" 
                      aria-selected="<?php echo empty($current_subkategori) ? 'true' : 'false'; ?>"
                      tabindex="<?php echo empty($current_subkategori) ? '0' : '-1'; ?>">
                <span>Semua</span>
              </button>
              <?php foreach ($relevant_subkategories as $term): 
                $active = ($current_subkategori === $term->slug);
                ?>
                <button class="acc-mk-chip <?php echo $active ? 'is-active' : ''; ?>" 
                        data-acc-subkategori="<?php echo esc_attr($term->slug); ?>"
                        role="tab"
                        aria-selected="<?php echo $active ? 'true' : 'false'; ?>"
                        tabindex="<?php echo $active ? '0' : '-1'; ?>">
                  <span><?php echo esc_html($term->name); ?></span>
                </button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div id="product-grid-container">
        <?php if ($show_products): ?>
          <?php
          $args = [
            'post_type' => 'accessories',
            'posts_per_page' => -1,
            'tax_query' => [
              'relation' => 'AND',
            ],
          ];

          $args['tax_query'][] = ['taxonomy' => 'kategori_accessories', 'field' => 'slug', 'terms' => $current_kategori];

          if (!empty($current_subkategori)) {
            $args['tax_query'][] = ['taxonomy' => 'subkategori_accessories', 'field' => 'slug', 'terms' => $current_subkategori];
          }
          $query = new WP_Query($args);

          if ($query->have_posts()): ?>
            <section id="product-grid" role="feed" aria-label="Daftar produk accessories">
              <?php while ($query->have_posts()): $query->the_post(); ?>
                <?php
                $price = get_post_meta(get_the_ID(), 'harga', true);
                $formatted_price = $price ? 'Rp ' . number_format($price, 0, ',', '.') : '';
                ?>
                <article class="product-card bg-white rounded-lg shadow-md overflow-hidden flex flex-col" role="article" aria-labelledby="product-title-<?php the_ID(); ?>">
    <a href="<?php the_permalink(); ?>" class="block w-full no-underline group">
        <div class="relative h-48">
            <?php if (has_post_thumbnail()): ?>
                <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium_large')); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover">
            <?php else: ?>
                <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                    <span>Gambar tidak tersedia</span>
                </div>
            <?php endif; ?>
            
            <!-- Product Status Badges -->
            <div class="product-badges">
                <?php
                // Add logic for badges based on product metadata or categories
                $is_best_seller = get_post_meta(get_the_ID(), 'best_seller', true);
                $is_new = get_post_meta(get_the_ID(), 'new_product', true);
                
                if ($is_best_seller):
                ?>
                    <span class="badge badge-best-seller">Best Seller</span>
                <?php endif; ?>
                
                <?php if ($is_new): ?>
                    <span class="badge badge-new">New</span>
                <?php endif; ?>
            </div>
        </div>
    </a>
    <div class="p-5 flex-grow flex flex-col">
        <h3 id="product-title-<?php the_ID(); ?>" class="text-lg font-semibold text-gray-800 truncate flex-grow"><?php the_title(); ?></h3>
        <div class="mt-4">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <?php 
                    if ($formatted_price): 
                    ?>
                        <p class="text-xs text-gray-600 uppercase">Harga Mulai</p>
                        <p class="text-xl font-bold text-blue-600 whitespace-nowrap overflow-hidden text-ellipsis"><?php echo esc_html($formatted_price); ?></p>
                    <?php endif; ?>
                </div>
                <a href="<?php the_permalink(); ?>" class="ml-4 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-500 text-white rounded-xl hover:from-blue-700 hover:to-blue-600 transition-all duration-300 text-sm font-semibold whitespace-nowrap shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                    Pilih
                </a>
            </div>
        </div>
    </div>
</article>
              <?php endwhile; ?>
            </section>
          <?php else: ?>
            <div class="mk-empty-state">
              <p>Tidak ada accessories tersedia untuk kombinasi ini.</p>
            </div>
          <?php endif;
          wp_reset_postdata();
          ?>
        <?php else: ?>
          <div class="mk-empty-state">
            <p>Silakan pilih kategori terlebih dahulu.</p>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </main>
</div>

<?php
get_template_part('layouts/footer');
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const accKategoriSelect = document.getElementById('kategori-select');
  const accSubLinks = document.querySelectorAll('[data-acc-subkategori]');
  const accGridContainer = document.getElementById('product-grid-container');
  
  const accState = {
    kategori: '',
    subkategori: '',
    isLoading: false
  };

  const accElements = {
    kategoriSelect: accKategoriSelect,
    subkategoriContainer: document.getElementById('acc-subkategori-container'),
    productGridContainer: accGridContainer
  };

  if (!accElements.productGridContainer) return;

  if (accElements.kategoriSelect) {
    accState.kategori = accElements.kategoriSelect.value;
  }

  const urlParams = new URLSearchParams(window.location.search);
  const urlKategori = urlParams.get('kategori_accessories');
  const urlSubkategori = urlParams.get('subkategori_accessories');
  
  if (urlKategori) accState.kategori = urlKategori;
  if (urlSubkategori) accState.subkategori = urlSubkategori;

  function updateAccURL() {
    const url = new URL(window.location);
    if (accState.kategori) url.searchParams.set('kategori_accessories', accState.kategori);
    else url.searchParams.delete('kategori_accessories');
    
    if (accState.subkategori) url.searchParams.set('subkategori_accessories', accState.subkategori);
    else url.searchParams.delete('subkategori_accessories');
    
    window.history.replaceState({}, '', url);
  }

  function updateAccActiveClasses() {
    if (!accElements.subkategoriContainer) return;
    const chips = accElements.subkategoriContainer.querySelectorAll('.acc-mk-chip');
    chips.forEach(chip => {
      const chipSubkategori = chip.getAttribute('data-acc-subkategori') || '';
      chip.classList.toggle('is-active', chipSubkategori === accState.subkategori);
      chip.setAttribute('aria-selected', chipSubkategori === accState.subkategori ? 'true' : 'false');
      chip.tabIndex = chipSubkategori === accState.subkategori ? '0' : '-1';
    });
  }

  function setAccLoading(loading) {
    accState.isLoading = loading;
    if (accElements.subkategoriContainer) {
      // Use opacity to indicate loading instead of specific animation on chips
      if (loading) {
        accElements.subkategoriContainer.classList.add('opacity-50', 'pointer-events-none');
      } else {
        accElements.subkategoriContainer.classList.remove('opacity-50', 'pointer-events-none');
      }
      
      // Remove spinner/animation on individual chips
      // accElements.subkategoriContainer.querySelectorAll('.acc-mk-chip').forEach(chip => {
      //   chip.classList.toggle('is-loading', loading);
      // });
    }
  }

  function fetchAccProducts() {
    if (!accElements.productGridContainer) return;
    
    setAccLoading(true);

    const formData = new FormData();
    formData.append('action', 'filter_accessories_products');
    formData.append('kategori_accessories', accState.kategori);
    formData.append('subkategori_accessories', accState.subkategori || '');
    formData.append('grid_id', 'product-grid');
    formData.append('nonce', '<?php echo wp_create_nonce("filter_accessories_nonce"); ?>');

    // Debug logging
    console.log('Fetching accessories products:', {
      kategori: accState.kategori,
      subkategori: accState.subkategori
    });

    const oldHeight = accElements.productGridContainer.offsetHeight;
    accElements.productGridContainer.style.minHeight = oldHeight + 'px';
    
    // Add loading state without removing content
    accElements.productGridContainer.classList.add('opacity-50', 'pointer-events-none');
    
    // Optional: Add overlay loader if desired, but opacity change is often smoother
    // accElements.productGridContainer.innerHTML = `...`; // Don't do this anymore

    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.ok ? response.text() : Promise.reject())
    .then(text => {
      try {
        const data = JSON.parse(text);
        console.log('AJAX Response:', data);
        if (data.success) {
          accElements.productGridContainer.innerHTML = data.data.html;
          accElements.productGridContainer.style.minHeight = '';
          updateAccURL();
          updateAccActiveClasses();
        } else throw new Error();
      } catch (e) {
        console.error('AJAX Error:', e, 'Response:', text);
        accElements.productGridContainer.innerHTML = '<div class="text-center py-8 text-red-600">Gagal memuat.</div>';
        accElements.productGridContainer.style.minHeight = '';
      }
    })
    .catch((error) => {
      console.error('Fetch Error:', error);
      accElements.productGridContainer.innerHTML = '<div class="text-center py-8 text-red-600">Koneksi gagal.</div>';
      accElements.productGridContainer.style.minHeight = '';
    })
    .finally(() => {
      setAccLoading(false);
      accElements.productGridContainer.classList.remove('opacity-50', 'pointer-events-none');
    });
  }

  function bindAccSubkategoriEvents() {
    if (!accElements.subkategoriContainer) return;

    // Event delegation
    accElements.subkategoriContainer.addEventListener('click', function(e) {
      const chip = e.target.closest('.acc-mk-chip');
      if (!chip) return;

      e.preventDefault();
      const clickedSubkategori = chip.getAttribute('data-acc-subkategori') || '';
      
      if (accState.subkategori === clickedSubkategori) return;

      accState.subkategori = clickedSubkategori;
      updateAccActiveClasses();
      fetchAccProducts();
    });
  }

  if (accElements.kategoriSelect) {
    accElements.kategoriSelect.addEventListener('change', function(e) {
      accState.kategori = e.target.value;
      accState.subkategori = ''; // Reset subkategori
      
      if (accState.kategori) {
        setAccLoading(true);
        fetchAccSubkategoriOptions().then(() => {
          const firstChip = accElements.subkategoriContainer?.querySelector('.acc-mk-chip');
          if (firstChip) {
            accState.subkategori = firstChip.getAttribute('data-acc-subkategori') || '';
          }
          updateAccActiveClasses();
          fetchAccProducts();
        }).catch(() => fetchAccProducts()); // Tetap fetch produk meskipun subkategori gagal
      } else {
        if (accElements.subkategoriContainer) {
          accElements.subkategoriContainer.innerHTML = '';
        }
        fetchAccProducts();
      }
    });
  }

  function fetchAccSubkategoriOptions() {
    if (!accState.kategori) return Promise.resolve();
    
    const formData = new FormData();
    formData.append('action', 'get_subkategori_options');
    formData.append('kategori_accessories', accState.kategori);
    formData.append('current_subkategori', accState.subkategori || '');
    formData.append('nonce', '<?php echo wp_create_nonce("filter_accessories_nonce"); ?>');

    return fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.ok ? response.text() : Promise.reject())
    .then(text => {
      try {
        const data = JSON.parse(text);
        if (data.success && data.data.html && accElements.subkategoriContainer) {
          accElements.subkategoriContainer.outerHTML = data.data.html;

          accElements.subkategoriContainer = document.getElementById('acc-subkategori-container');
          
          // Update active classes based on current state
          updateAccActiveClasses();
          bindAccSubkategoriEvents();
        }
      } catch (e) {
        console.error('Subkategori fetch error:', e);
      }
    });
  }

  // Initialize
  console.log('Accessories: Initializing...');
  console.log('Accessories: Elements found:', {
    kategoriSelect: !!accElements.kategoriSelect,
    subkategoriContainer: !!accElements.subkategoriContainer,
    productGridContainer: !!accElements.productGridContainer
  });
  console.log('Accessories: Initial state:', accState);
  
  updateAccActiveClasses();
  bindAccSubkategoriEvents();
  
  // Initial load if we have kategori
  // if (accState.kategori) {
  //   fetchAccProducts();
  // }
});
</script>