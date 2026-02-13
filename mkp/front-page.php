<?php
include 'layouts/header.php';

$images = array();
for ($i = 1; $i <= 11; $i++) {
    $img = get_field('slider_image_' . $i);
    if ($img) {
        $images[] = $img;
    }
}
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Satoshi:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@800&display=swap" rel="stylesheet">

<style>
.custom-dropdown {
  position: relative;
  display: inline-block;
  width: 100%;
}

.custom-dropdown-trigger {
  background-color: rgba(255, 255, 255, .08) !important;
  border: 1px solid rgba(255, 255, 255, .14) !important;
  color: rgba(255, 255, 255, .92) !important;
  border-radius: var(--mk-r2) !important;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, .10) !important;
  font-family: var(--font-heading) !important;
  font-weight: 700 !important;
  letter-spacing: .2px !important;
  font-size: 14px !important;
  line-height: 1.15 !important;
  padding: 12px 16px;
  width: 100%;
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
  transition: all 0.2s ease;
}

.custom-dropdown-trigger:hover {
  border-color: rgba(255, 255, 255, .24) !important;
}

.custom-dropdown-trigger:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(56, 189, 248, .25), 0 0 0 1px rgba(56, 189, 248, .38) !important;
  border-color: rgba(56, 189, 248, .55) !important;
}

.custom-dropdown-menu {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  background: var(--mk-ink-2);
  border: 1px solid rgba(255, 255, 255, .10);
  border-radius: var(--mk-r2);
  box-shadow: var(--mk-e2);
  max-height: 300px;
  overflow-y: auto;
  z-index: 50;
  margin-top: 4px;
  padding: 8px 0;
  list-style: none;
}

.custom-dropdown-menu li {
  padding: 12px 20px;
  cursor: pointer;
  font-family: var(--font-heading);
  font-weight: 600;
  font-size: 14px;
  color: rgba(255, 255, 255, .86);
  transition: background 0.2s ease;
}

.custom-dropdown-menu li:hover,
.custom-dropdown-menu li.active {
  background: rgba(56, 189, 248, .12);
  color: rgba(255, 255, 255, .96);
}

.custom-dropdown-menu li:active {
  background: rgba(230, 0, 18, .18);
}

  .mkp-360-viewer {
    touch-action: none !important;
    user-select: none !important;
    -webkit-user-drag: none !important;
  }
  
  .mkp-360-viewer img {
    pointer-events: none !important;
    user-select: none !important;
    -webkit-user-drag: none !important;
  }

  :root {
    --mk-ink: #0B1220;
    --mk-ink-2: #111B2E;
    --mk-paper: #F5F7FB;
    --mk-white: #FFFFFF;
    --mk-line: rgba(255, 255, 255, .10);
    --mk-line-2: rgba(11, 18, 32, .10);
    --mk-red: #E60012;
    --mk-red-2: #FF1F34;
    --mk-blue: #1D4ED8;
    --mk-cyan: #38BDF8;
    --mk-text: rgba(11, 18, 32, .92);
    --mk-text-soft: rgba(11, 18, 32, .72);
    --mk-text-inv: rgba(255, 255, 255, .92);
    --mk-text-inv-soft: rgba(255, 255, 255, .72);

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

    /* Design system reset: tighter rhythm, more technical corners, and clearer elevation */
    --mk-space-1: 6px;
    --mk-space-2: 10px;
    --mk-space-3: 14px;
    --mk-space-4: 18px;
    --mk-space-5: 24px;
    --mk-space-6: 32px;
    --mk-space-7: 44px;
    --mk-space-8: 64px;

    --mk-r1: 12px;
    --mk-r2: 16px;
    --mk-r3: 22px;

    --mk-e1: 0 10px 24px rgba(2, 6, 23, .12);
    --mk-e2: 0 18px 46px rgba(2, 6, 23, .18);
    --mk-e3: 0 24px 70px rgba(2, 6, 23, .22);
    --mk-blur: 16px;

    --mk-header-offset: 88px;
    --mk-transition: all 0.26s cubic-bezier(0.2, 0.8, 0.2, 1);
    --mk-transition-fast: all 0.18s cubic-bezier(0.2, 0.8, 0.2, 1);

    --font-heading: "Satoshi", system-ui, sans-serif;
    --font-body: "Inter", system-ui, sans-serif;
    --font-hero: "Orbitron", system-ui, sans-serif;
  }

  /* HERO (flagship Yamaha feel) */
  .mk-hero {
    position: relative;
    padding: var(--mk-space-7) 0 var(--mk-space-5);
    overflow: hidden;
    margin-bottom: var(--mk-space-5);
  }

  .mk-hero__bg {
    position: absolute;
    inset: 0;
    background:
      radial-gradient(900px 460px at 12% 10%, rgba(56, 189, 248, .18), transparent 60%),
      radial-gradient(900px 460px at 88% 18%, rgba(230, 0, 18, .16), transparent 56%),
      linear-gradient(145deg, #050B17, #0F1A2C);
  }

  .mk-hero__bg img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: .22;
    filter: saturate(1.12) contrast(1.1);
    mix-blend-mode: overlay;
  }

  .mk-hero__overlay {
    position: absolute;
    inset: 0;
    background:
      linear-gradient(180deg, rgba(5, 11, 23, .30), rgba(5, 11, 23, .92)),
      linear-gradient(90deg, rgba(230, 0, 18, .18), transparent 45%, rgba(56, 189, 248, .12));
  }

  .mk-hero__cutlines {
    position: absolute;
    inset: -40% -10%;
    transform: rotate(-14deg);
    background: repeating-linear-gradient(
      90deg,
      rgba(255, 255, 255, .06) 0,
      rgba(255, 255, 255, .06) 1px,
      transparent 1px,
      transparent 22px
    );
    opacity: .35;
    pointer-events: none;
  }

  .mk-hero__content {
    position: relative;
    z-index: 1;
    padding: 0;
  }

  .mk-hero__grid {
    display: grid;
    grid-template-columns: 1.15fr .85fr;
    gap: var(--mk-space-6);
    align-items: end;
  }

  .mk-hero__card {
    border-radius: var(--mk-r3);
    background: rgba(255, 255, 255, .06);
    border: 1px solid rgba(255, 255, 255, .14);
    box-shadow: var(--mk-e2);
    -webkit-backdrop-filter: blur(var(--mk-blur));
    backdrop-filter: blur(var(--mk-blur));
    padding: var(--mk-space-6);
    position: relative;
    overflow: hidden;
  }

  .mk-hero__card::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(800px 320px at 20% 20%, rgba(56, 189, 248, .20), transparent 60%),
      radial-gradient(760px 300px at 88% 22%, rgba(230, 0, 18, .18), transparent 58%);
    opacity: .85;
    pointer-events: none;
  }

  .mk-hero__card > * {
    position: relative;
    z-index: 1;
  }

  .mk-hero__brand {
    display: flex;
    align-items: baseline;
    gap: 10px;
    margin-bottom: var(--mk-space-3);
  }

  .mk-hero__brandmark {
    font-family: var(--font-hero);
    letter-spacing: 1.2px;
    text-transform: uppercase;
    font-size: 13px;
    color: var(--mk-text-inv);
    position: relative;
    padding-left: 14px;
  }

  .mk-hero__brandmark::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    width: 10px;
    height: 10px;
    transform: translateY(-50%) rotate(45deg);
    background: var(--mk-red);
    box-shadow: 0 0 0 4px rgba(230, 0, 18, .18);
  }

  .mk-hero__dealer {
    font-family: var(--font-heading);
    font-weight: 700;
    color: var(--mk-text-inv-soft);
    font-size: 13px;
    letter-spacing: .25px;
  }

  .mk-hero__title {
    font-family: var(--font-hero);
    color: var(--mk-white);
    font-weight: 800;
    letter-spacing: .9px;
    font-size: clamp(32px, 4vw, 56px);
    line-height: 1.02;
    margin: 0;
    text-transform: uppercase;
  }

  .mk-hero__subtitle {
    margin: var(--mk-space-3) 0 0;
    color: var(--mk-text-inv-soft);
    font-size: clamp(14px, 1.25vw, 18px);
    letter-spacing: .2px;
    font-weight: 500;
    line-height: 1.5;
    max-width: 60ch;
  }

  .mk-hero__aside {
    display: grid;
    gap: var(--mk-space-3);
  }

  .mk-hero__panel {
    border-radius: var(--mk-r2);
    background: rgba(255, 255, 255, .08);
    border: 1px solid rgba(255, 255, 255, .14);
    padding: var(--mk-space-4);
    box-shadow: var(--mk-e1);
    -webkit-backdrop-filter: blur(calc(var(--mk-blur) - 4px));
    backdrop-filter: blur(calc(var(--mk-blur) - 4px));
  }

  .mk-hero__panelTitle {
    font-family: var(--font-heading);
    font-weight: 800;
    font-size: 12px;
    letter-spacing: .35px;
    text-transform: uppercase;
    color: rgba(255, 255, 255, .86);
    margin: 0 0 10px;
  }

  .mk-hero__panelBody {
    color: rgba(255, 255, 255, .72);
    font-size: 13px;
    line-height: 1.5;
  }

  /* FILTER (command deck) */
  .mk-filter-sentinel { height: 1px; }

  .mk-filter {
    position: relative;
    z-index: 40;
    margin: 0 auto var(--mk-space-5);
  }

  .mk-filter__panel {
    border-radius: var(--mk-r3);
    background: linear-gradient(135deg, rgba(11, 18, 32, .94), rgba(17, 27, 46, .88));
    border: 1px solid rgba(255, 255, 255, .10);
    box-shadow: var(--mk-e2);
    -webkit-backdrop-filter: blur(var(--mk-blur));
    backdrop-filter: blur(var(--mk-blur));
    padding: var(--mk-space-2) var(--mk-space-3);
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
    background: linear-gradient(180deg, var(--mk-red), rgba(230, 0, 18, .15));
    opacity: .95;
  }

  .mk-filter__top {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--mk-space-3);
    align-items: end;
  }

  .mk-field {
    display: grid;
    gap: 8px;
    min-width: 0;
  }

  .mk-label {
    font-family: var(--font-heading);
    font-weight: 800;
    font-size: 12px;
    letter-spacing: .28px;
    color: rgba(255, 255, 255, .78);
    text-transform: uppercase;
  }

  .custom-select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
  }

  #kategori-select {
    background-color: rgba(255, 255, 255, .08) !important;
    border-color: rgba(255, 255, 255, .14) !important;
    color: rgba(255, 255, 255, .92) !important;
    border-radius: var(--mk-r2) !important;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .10) !important;
    font-family: var(--font-heading) !important;
    font-weight: 700 !important;
    letter-spacing: .2px !important;
    font-size: 14px !important;
    line-height: 1.15 !important;
    box-sizing: border-box !important;
    transition: none !important;
    padding-top: 12px !important;
    padding-bottom: 12px !important;
    min-height: 48px !important;
    text-size-adjust: 100% !important;
  }

  /* Dropdown stability (Windows hover/selection can look like it "jumps" if metrics differ) */
  #kategori-select:hover {
    border-color: rgba(255, 255, 255, .14) !important;
    font-size: 14px !important;
    line-height: 1.15 !important;
    font-weight: 700 !important;
  }

  #kategori-select option {
    font-family: var(--font-heading);
    font-size: 14px;
    font-weight: 600;
    line-height: 1.15;
  }

  #kategori-select:focus {
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, .25), 0 0 0 1px rgba(56, 189, 248, .38) !important;
    border-color: rgba(56, 189, 248, .55) !important;
    font-size: 14px !important;
    line-height: 1.15 !important;
    font-weight: 700 !important;
  }

  .mk-subcats {
    margin-top: var(--mk-space-3);
    display: flex;
    gap: 10px;
    align-items: center;
    overflow-x: auto;
    padding: 6px 2px 10px;
    scroll-snap-type: x mandatory;
    position: relative;
  }

  .mk-subcats::-webkit-scrollbar { height: 8px; }
  .mk-subcats::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, .18); border-radius: 999px; }

  .mk-subcats::after {
    content: '';
    position: sticky;
    right: 0;
    width: 56px;
    height: 100%;
    flex: 0 0 56px;
    background: linear-gradient(90deg, transparent, rgba(11, 18, 32, .96));
    pointer-events: none;
  }

  .mk-chip {
    scroll-snap-align: start;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    min-height: 52px;
    padding: 12px 16px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, .14);
    background: rgba(255, 255, 255, .06);
    color: rgba(255, 255, 255, .86);
    text-decoration: none;
    font-family: var(--font-heading);
    font-weight: 800;
    font-size: 12px;
    letter-spacing: .25px;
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
    inset: 0;
    background: radial-gradient(260px 120px at 0% 50%, rgba(56, 189, 248, .18), transparent 70%);
    opacity: 0;
    transition: var(--mk-transition-fast);
    pointer-events: none;
  }

  .mk-chip > * {
    position: relative;
    z-index: 1;
  }

  .mk-chip:hover:not(.is-active) {
    transform: translateY(-1px);
    border-color: rgba(56, 189, 248, .42);
    background: rgba(255, 255, 255, .10);
    box-shadow: 0 12px 30px rgba(2, 6, 23, .28);
  }

  .mk-chip:hover:not(.is-active)::before {
    opacity: 1;
  }

  .mk-chip.is-active {
    background: linear-gradient(135deg, rgba(230, 0, 18, .18), rgba(255, 255, 255, .08));
    border-color: rgba(230, 0, 18, .50);
    box-shadow: 0 18px 44px rgba(2, 6, 23, .32), 0 0 0 1px rgba(230, 0, 18, .22);
    color: rgba(255, 255, 255, .96);
    transform: translateY(-1px);
  }

  .mk-chip.is-loading {
    pointer-events: none;
    opacity: .72;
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
    border-top-color: var(--mk-cyan);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
  }

  @keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }

  .mk-results {
    margin-top: var(--mk-space-5);
  }

  .mk-results__head {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: var(--mk-space-4);
    margin: 0 0 var(--mk-space-4);
  }

  .mk-results__title {
    margin: 0;
    font-family: var(--font-heading);
    font-weight: 900;
    letter-spacing: .25px;
    font-size: 18px;
    color: rgba(11, 18, 32, .92);
  }

  .mk-results__note {
    margin: 0;
    font-size: 12px;
    color: rgba(11, 18, 32, .60);
    letter-spacing: .2px;
  }

  #product-grid {
    gap: 18px !important;
    justify-items: start !important;
    justify-content: start !important;
  }

  @media (min-width: 1024px) {
    #product-grid {
      grid-template-columns: repeat(3, minmax(260px, 320px)) !important;
      justify-content: start !important;
      justify-items: start !important;
    }

    #product-grid:has(> .product-card:nth-child(1)):not(:has(> .product-card:nth-child(2))) {
      grid-template-columns: repeat(1, minmax(260px, 320px)) !important;
    }

    #product-grid:has(> .product-card:nth-child(2)):not(:has(> .product-card:nth-child(3))) {
      grid-template-columns: repeat(2, minmax(260px, 320px)) !important;
    }
  }

  @media (min-width: 1280px) {
    #product-grid {
      grid-template-columns: repeat(4, minmax(260px, 320px)) !important;
    }
  }

  /* Motor Grid Styles - Updated to match accessories */
  .motor-grid {
    display: grid;
    gap: 20px;
    justify-items: stretch;
    align-items: stretch;
    grid-template-columns: repeat(2, 1fr);
  }

  /* Motor Card Styling - Apply same styling as accessories */
  .motor-grid .product-card {
    border-radius: var(--mk-r2) !important;
    border: 1px solid var(--card-border-rest) !important;
    background: var(--mk-white) !important;
    box-shadow: var(--card-shadow-rest) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    position: relative;
    overflow: hidden;
    transform-origin: center;
    will-change: transform, box-shadow;
    min-height: 380px;
    display: flex;
    flex-direction: column;
  }

  /* Premium gradient overlay for motor cards */
  .motor-grid .product-card::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    right: 0;
    bottom: 0;
    background: var(--yamaha-gradient-subtle);
    opacity: 0;
    transition: opacity 0.4s ease;
    pointer-events: none;
    z-index: 1;
  }

  .motor-grid .product-card:hover {
    transform: var(--card-transform-hover) !important;
    border-color: var(--card-border-hover) !important;
    box-shadow: var(--card-shadow-hover) !important;
  }

  .motor-grid .product-card:hover::before {
    opacity: 1;
  }

  /* Enhanced image container for motor cards */
  .motor-grid .product-card .relative.h-48 {
    height: 220px !important;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(0, 51, 160, 0.08), rgba(0, 102, 204, 0.04));
    position: relative;
    flex-shrink: 0;
  }

  /* Image zoom effect for motor cards */
  .motor-grid .product-card .relative.h-48 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), filter 0.3s ease;
  }

  .motor-grid .product-card:hover .relative.h-48 img {
    transform: scale(1.08);
    filter: brightness(1.05) saturate(1.1);
  }

  /* Motor card content styling */
  .motor-grid .product-card .p-5 {
    padding: 20px !important;
    display: flex;
    flex-direction: column;
    flex: 1;
    position: relative;
    z-index: 2;
  }

  /* Motor card title */
  .motor-grid .product-card h3 {
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 16px !important;
    line-height: 1.4 !important;
    margin-bottom: 4px !important;
    color: var(--yamaha-blue-dark) !important;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 44px !important;
    transition: color 0.2s ease;
  }

  .motor-grid .product-card:hover h3 {
    color: var(--yamaha-blue) !important;
  }

  /* Motor card varian text */
  .motor-grid .product-card p.text-xs.text-gray-600.uppercase.tracking-wide {
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 9px !important;
    letter-spacing: 0.6px !important;
    color: rgba(0, 51, 160, 0.6) !important;
    text-transform: uppercase;
    margin-bottom: 6px !important;
  }

  /* Motor card price section */
  .motor-grid .product-card .p-5 > div {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-top: 0;
  }

  .motor-grid .product-card .p-5 .flex.items-center.justify-between {
    align-items: center;
    gap: 12px;
  }

  /* Motor card price label */
  .motor-grid .product-card p.text-xs.text-gray-600.uppercase {
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 9px !important;
    letter-spacing: 0.6px !important;
    color: rgba(0, 51, 160, 0.7) !important;
    text-transform: uppercase;
    margin-bottom: 1px !important;
    white-space: nowrap !important;
  }

  /* Motor card price display */
  .motor-grid .product-card p.text-xl.font-bold.text-blue-600 {
    color: var(--yamaha-blue) !important;
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 16px !important;
    line-height: 1.2 !important;
    margin: 0 !important;
    position: relative;
  }

  /* Motor card "Tanyakan via WhatsApp" text */
  .motor-grid .product-card p.text-xs.font-semibold.text-green-600 {
    color: #059669 !important;
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 10px !important;
    line-height: 1.2 !important;
    margin: 0 !important;
    white-space: nowrap !important;
    letter-spacing: 0.3px !important;
  }

  /* Motor card button */
  .motor-grid .product-card a.ml-4 {
    background: var(--yamaha-gradient) !important;
    border-radius: 999px !important;
    padding: 10px 18px !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    font-family: var(--font-heading) !important;
    letter-spacing: 0.5px !important;
    text-transform: uppercase;
    color: white !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 51, 160, 0.3) !important;
  }

  .motor-grid .product-card a.ml-4:hover {
    transform: translateY(-2px) scale(1.05) !important;
    box-shadow: 0 8px 20px rgba(0, 51, 160, 0.4) !important;
    filter: brightness(1.1) !important;
  }

  /* Responsive Motor Grid - Complete Breakpoint Coverage */
  
  /* Extra Small Devices (Portrait Phones) - 2x2 Grid */
  @media (max-width: 480px) {
    .motor-grid {
      grid-template-columns: repeat(2, 1fr) !important;
      gap: 6px !important;
      padding: 0 8px;
    }
    
    .motor-grid .product-card {
      min-height: auto !important;
      max-height: none !important;
      display: flex;
      flex-direction: column;
    }
    
    .motor-grid .product-card .relative.h-48 {
      height: 192px !important;
      flex-shrink: 0;
    }
    
    /* MAIN FIX - Override a.block.h-full.flex.flex-col */
    .motor-grid .product-card > a.block.h-full.flex.flex-col {
      display: flex !important;
      flex-direction: column !important;
      height: auto !important;
      min-height: auto !important;
      max-height: none !important;
      flex: 1 1 auto !important;
    }
    
    /* MAIN FIX - Override p-5 flex flex-col flex-grow */
    .motor-grid .product-card .p-5 {
      padding: 8px !important;
      display: flex !important;
      flex-direction: column !important;
      flex: 1 !important;
      height: auto !important;
      min-height: 0 !important;
    }
    
    .motor-grid .product-card h3 {
      font-size: 10px !important;
      min-height: auto !important;
      line-height: 1.2 !important;
      margin-bottom: 1px !important;
      flex-shrink: 0;
    }
    
    .motor-grid .product-card p.text-xs.text-gray-600.uppercase {
      font-size: 6px !important;
      margin-bottom: 1px !important;
      white-space: nowrap !important;
      flex-shrink: 0;
    }
    
    .motor-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 11px !important;
      margin-bottom: 1px !important;
      flex-shrink: 0;
    }
    
    /* Motor card button - SPAN element - HIDE ON MOBILE */
    .motor-grid .product-card span.px-4.py-2 {
      display: none !important;
    }
    
    .motor-grid .product-card a.ml-4 {
      display: none !important;
    }
    
    /* Tight spacing for mobile */
    .motor-grid .product-card .p-5 > div {
      gap: 1px !important;
      display: flex;
      flex-direction: column;
      flex: 1 !important;
      min-height: 0 !important;
    }
    
    .motor-grid .product-card .p-5 .flex.items-center.justify-between {
      align-items: center;
      gap: 4px !important;
      flex-wrap: nowrap !important;
      margin-top: auto !important;
    }
    
    .motor-grid .product-card p.text-xs.text-gray-600.uppercase {
      margin-bottom: 0px !important;
      white-space: nowrap !important;
    }
  }

  /* Small Devices (Landscape Phones) */
  @media (min-width: 481px) and (max-width: 767px) {
    .motor-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }
    
    .motor-grid .product-card {
      min-height: 280px;
      display: flex;
      flex-direction: column;
    }
    
    .motor-grid .product-card .relative.h-48 {
      height: 150px !important;
      flex-shrink: 0;
    }
    
    /* Override a.block.h-full.flex.flex-col - MAIN FIX */
    .motor-grid .product-card > a.block.h-full.flex.flex-col {
      display: flex !important;
      flex-direction: column !important;
      height: auto !important;
      min-height: 0 !important;
      max-height: none !important;
      flex: 0 1 auto !important;
    }
    
    /* Override p-5 flex flex-col flex-grow - Main Fix */
    .motor-grid .product-card .p-5 {
      padding: 12px !important;
      display: flex !important;
      flex-direction: column !important;
      flex: 0 1 auto !important;
      flex-grow: 0 !important;
      min-height: 0 !important;
      max-height: none !important;
      height: auto !important;
    }
    
    .motor-grid .product-card h3 {
      font-size: 11px !important;
      min-height: 30px !important;
      margin-bottom: 2px !important;
      flex-shrink: 0;
    }
    
    .motor-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 13px !important;
      margin-bottom: 2px !important;
      flex-shrink: 0;
    }
    
    .motor-grid .product-card a.ml-4 {
      padding: 5px 10px !important;
      font-size: 8px !important;
      min-width: auto !important;
      width: auto !important;
      flex-shrink: 1 !important;
      margin-top: auto !important;
    }
    
    /* Tight spacing for small mobile */
    .motor-grid .product-card .p-5 > div {
      gap: 1px !important;
      display: flex;
      flex-direction: column;
      flex: 0 1 auto !important;
      min-height: 0 !important;
    }
    
    .motor-grid .product-card .p-5 .flex.items-center.justify-between {
      align-items: center;
      gap: 6px !important;
      flex-wrap: nowrap !important;
      margin-top: auto !important;
    }
  }

  /* Medium Devices (Tablets) */
  @media (min-width: 768px) and (max-width: 1023px) {
    .motor-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }
    
    .motor-grid .product-card {
      min-height: 330px;
    }
    
    .motor-grid .product-card .relative.h-48 {
      height: 200px !important;
    }
    
    .motor-grid .product-card h3 {
      font-size: 15px !important;
      min-height: 42px !important;
    }
    
    .motor-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 16px !important;
    }
  }

  /* Large Devices (Desktops) */
  @media (min-width: 1024px) and (max-width: 1279px) {
    .motor-grid {
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
    }
    
    .motor-grid .product-card {
      min-height: 340px;
    }
    
    .motor-grid .product-card .relative.h-48 {
      height: 210px !important;
    }
    
    .motor-grid .product-card h3 {
      font-size: 15px !important;
      min-height: 42px !important;
    }
  }

  /* Extra Large Devices (Large Desktops) */
  @media (min-width: 1280px) {
    .motor-grid {
      grid-template-columns: repeat(4, 1fr);
      gap: 32px;
    }
    
    .motor-grid .product-card {
      min-height: 350px;
    }
    
    .motor-grid .product-card .relative.h-48 {
      height: 220px !important;
    }
    
    .motor-grid .product-card h3 {
      font-size: 16px !important;
      min-height: 44px !important;
    }
  }

  /* Ultra Wide Screens */
  @media (min-width: 1536px) {
    .motor-grid {
      grid-template-columns: repeat(4, 1fr);
      gap: 36px;
    }
    
    .motor-grid .product-card {
      min-height: 360px;
    }
    
    .motor-grid .product-card .relative.h-48 {
      height: 230px !important;
    }
  }

  @media (max-width: 767px) {
    .mk-chip {
      font-size: 11px !important;
      font-weight: 700 !important;
      letter-spacing: .15px !important;
      min-height: 44px !important;
      padding: 12px 16px !important;
      border-radius: 22px !important;
      text-align: center !important;
      justify-content: center !important;
    }
    
    .mk-subcats {
      gap: 8px !important;
      padding: 4px 2px 8px !important;
    }
    
    .mk-subcats::after {
      width: 40px !important;
      flex: 0 0 40px !important;
    }
  }

  @media (max-width: 480px) {
    .mk-chip {
      font-size: 10px !important;
      font-weight: 600 !important;
      letter-spacing: .1px !important;
      min-height: 40px !important;
      padding: 10px 14px !important;
      border-radius: 20px !important;
      text-align: center !important;
      justify-content: center !important;
    }
    
    .mk-subcats {
      gap: 6px !important;
      padding: 2px 2px 6px !important;
    }
    
    .mk-subcats::after {
      width: 32px !important;
      flex: 0 0 32px !important;
    }
  }

  .product-card {
    border-radius: var(--mk-r2) !important;
    border: 1px solid var(--card-border-rest) !important;
    background: var(--mk-white) !important;
    box-shadow: var(--card-shadow-rest) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    position: relative;
    overflow: hidden;
    transform-origin: center;
    will-change: transform, box-shadow;
  }

  /* Premium gradient overlay */
  .product-card::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    right: 0;
    bottom: 0;
    background: var(--yamaha-gradient-subtle);
    opacity: 0;
    transition: opacity 0.4s ease;
    pointer-events: none;
    z-index: 1;
  }

  .product-card:hover {
    transform: var(--card-transform-hover) !important;
    border-color: var(--card-border-hover) !important;
    box-shadow: var(--card-shadow-hover) !important;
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
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 14px !important;
    line-height: 1.4 !important;
    margin-bottom: 12px !important;
    color: var(--yamaha-blue-dark) !important;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 40px !important;
    transition: color 0.2s ease;
  }

  .product-card:hover h3 {
    color: var(--yamaha-blue) !important;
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
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 10px !important;
    letter-spacing: 0.8px !important;
    color: rgba(0, 51, 160, 0.7) !important;
    text-transform: uppercase;
    margin-bottom: 4px !important;
  }

  /* Enhanced price display */
  .product-card p.text-xl.font-bold.text-blue-600 {
    color: var(--yamaha-blue) !important;
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 18px !important;
    line-height: 1.2 !important;
    margin: 0 !important;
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
  .product-card span.px-4.py-2.bg-blue-600 {
    background: var(--yamaha-gradient) !important;
    border-radius: 999px !important;
    padding: 10px 20px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    font-family: var(--font-heading) !important;
    letter-spacing: 0.6px !important;
    text-transform: uppercase;
    color: white !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 51, 160, 0.3) !important;
  }

  /* Button ripple effect */
  .product-card span.px-4.py-2.bg-blue-600::before {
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

  .product-card span.px-4.py-2.bg-blue-600:hover::before {
    width: 300px;
    height: 300px;
  }

  .product-card span.px-4.py-2.bg-blue-600:hover {
    transform: translateY(-2px) scale(1.05) !important;
    box-shadow: 0 8px 20px rgba(0, 51, 160, 0.4) !important;
    filter: brightness(1.1) !important;
  }

  .product-card span.px-4.py-2.bg-blue-600:active {
    transform: translateY(0) scale(0.98) !important;
    box-shadow: 0 4px 12px rgba(0, 51, 160, 0.3) !important;
  }

  @media (max-width: 767px) {
    .product-card h3 {
      font-size: 14px !important;
      line-height: 1.3 !important;
      margin-bottom: 6px !important;
    }

    .product-card p.text-xs.text-gray-600.uppercase {
      font-size: 11px !important;
      margin-bottom: 3px !important;
    }

    .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 16px !important;
      line-height: 1.2 !important;
    }

    .product-card .p-5 > div {
      gap: 8px !important;
    }

    .product-card .p-5 {
      padding: 12px 14px 14px !important;
    }
  }

  @media (max-width: 480px) {
    .product-card h3 {
      font-size: 13px !important;
      line-height: 1.25 !important;
      margin-bottom: 5px !important;
    }

    .product-card p.text-xs.text-gray-600.uppercase {
      font-size: 10px !important;
      margin-bottom: 2px !important;
    }

    .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 14px !important;
      line-height: 1.15 !important;
    }

    .product-card .p-5 > div {
      gap: 6px !important;
    }

    .product-card .p-5 {
      padding: 10px 12px 12px !important;
    }

    .mk-results__head {
      display: none !important;
    }
  }

  /* Accessories grid: match archive-accessories exactly */
  #acc-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    padding: 24px 0;
  }

  /* Product Cards - match archive-accessories exactly */
  #acc-grid .product-card {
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
  #acc-grid .product-card::before {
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

  #acc-grid .product-card:hover {
    transform: var(--card-transform-hover);
    border-color: var(--card-border-hover);
    box-shadow: var(--card-shadow-hover);
  }

  #acc-grid .product-card:hover::before {
    opacity: 1;
  }

  /* Enhanced image container with Yamaha blue accent */
  #acc-grid .product-card .relative.h-48 {
    height: 200px !important;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(0, 51, 160, 0.08), rgba(0, 102, 204, 0.04));
    position: relative;
  }

  /* Image zoom effect on hover */
  #acc-grid .product-card .relative.h-48 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), filter 0.3s ease;
  }

  #acc-grid .product-card:hover .relative.h-48 img {
    transform: scale(1.08);
    filter: brightness(1.05) saturate(1.1);
  }

  /* Enhanced card content area */
  #acc-grid .product-card .p-5 {
    padding: 20px !important;
    display: flex;
    flex-direction: column;
    height: 100%;
    position: relative;
    z-index: 2;
  }

  /* Product title with enhanced typography */
  #acc-grid .product-card h3 {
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

  #acc-grid .product-card:hover h3 {
    color: var(--yamaha-blue);
  }

  /* Price section with enhanced hierarchy */
  #acc-grid .product-card .p-5 > div {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: auto;
  }

  #acc-grid .product-card .flex.items-center.justify-between {
    align-items: flex-end;
    gap: 12px;
  }

  /* "Harga Mulai" label */
  #acc-grid .product-card p.text-xs.text-gray-600.uppercase {
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 10px;
    letter-spacing: 0.8px;
    color: rgba(0, 51, 160, 0.7);
    text-transform: uppercase;
    margin-bottom: 4px;
  }

  /* Enhanced price display */
  #acc-grid .product-card p.text-xl.font-bold.text-blue-600 {
    color: var(--yamaha-blue);
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 18px;
    line-height: 1.2;
    margin: 0;
    position: relative;
  }

  /* Price accent underline */
  #acc-grid .product-card p.text-xl.font-bold.text-blue-600::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--yamaha-gradient);
    transition: width 0.3s ease;
  }

  #acc-grid .product-card:hover p.text-xl.font-bold.text-blue-600::after {
    width: 100%;
  }

  /* Enhanced button with Yamaha branding */
  #acc-grid .product-card span.px-4.py-2.bg-blue-600 {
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

  /* Button ripple effect */
  #acc-grid .product-card span.px-4.py-2.bg-blue-600::before {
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

  #acc-grid .product-card span.px-4.py-2.bg-blue-600:hover::before {
    width: 300px;
    height: 300px;
  }

  #acc-grid .product-card span.px-4.py-2.bg-blue-600:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 51, 160, 0.4);
    filter: brightness(1.1);
  }

  #acc-grid .product-card span.px-4.py-2.bg-blue-600:active {
    transform: translateY(0) scale(0.98);
    box-shadow: 0 4px 12px rgba(0, 51, 160, 0.3);
  }

  /* Mobile responsive styles - match archive-accessories */
  @media (max-width: 768px) {
    #acc-grid .product-card {
      border-radius: 14px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #acc-grid .product-card:hover {
      transform: translateY(-4px) scale(1.01);
    }

    #acc-grid .product-card .relative.h-48 {
      height: 160px !important;
    }

    #acc-grid .product-card .p-5 {
      padding: 16px !important;
    }

    #acc-grid .product-card h3 {
      font-size: 12px;
      line-height: 1.3;
      margin-bottom: 8px;
      min-height: 32px;
    }

    #acc-grid .product-card p.text-xs.text-gray-600.uppercase {
      font-size: 9px;
      margin-bottom: 3px;
    }

    #acc-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 14px;
      line-height: 1.2;
    }

    #acc-grid .product-card span.px-4.py-2.bg-blue-600 {
      padding: 8px 16px;
      font-size: 11px;
    }
    
    /* Hide button on mobile with !important - match archive-accessories */
    #acc-grid .product-card a.px-5.py-2.5 {
      display: none !important;
    }
    
    /* Also hide any other similar buttons */
    #acc-grid .product-card a.ml-4 {
      display: none !important;
    }
    
    #acc-grid .product-card span.px-4.py-2.bg-blue-600 {
      display: none !important;
    }
  }

  @media (max-width: 640px) {
    #acc-grid .product-card {
      border-radius: 12px;
    }

    #acc-grid .product-card:hover {
      transform: translateY(-3px) scale(1.005);
    }

    #acc-grid .product-card .relative.h-48 {
      height: 140px !important;
    }

    #acc-grid .product-card .p-5 {
      padding: 12px !important;
    }

    #acc-grid .product-card h3 {
      font-size: 11px;
      line-height: 1.25;
      margin-bottom: 6px;
      min-height: 28px;
    }

    #acc-grid .product-card p.text-xs.text-gray-600.uppercase {
      font-size: 8px;
      margin-bottom: 2px;
    }

    #acc-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 13px;
    }

    #acc-grid .product-card span.px-4.py-2.bg-blue-600 {
      padding: 6px 14px;
      font-size: 10px;
    }
  }

  /* Responsive Grid Breakpoints - match archive-accessories */
  @media (min-width: 640px) {
    #acc-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
  }

  @media (min-width: 768px) {
    #acc-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }
  }

  @media (min-width: 1024px) {
    #acc-grid {
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
    }
  }

  @media (min-width: 1280px) {
    #acc-grid {
      grid-template-columns: repeat(4, 1fr);
      gap: 32px;
    }
  }

  .mk-results__head {
      display: none !important;
    }


  @media (max-width: 900px) {
    .mk-hero__grid {
      grid-template-columns: 1fr;
      gap: var(--mk-space-4);
    }
  }

  @media (max-width: 640px) {
    .mk-shell { padding-bottom: 52px; }
    .mk-hero { padding: var(--mk-space-6) 0 var(--mk-space-4); margin-bottom: var(--mk-space-4); }
    .mk-hero__card { padding: var(--mk-space-5); }
    .mk-filter { margin-bottom: var(--mk-space-4); }
    .mk-filter__panel { padding: var(--mk-space-4) var(--mk-space-4); border-radius: var(--mk-r2); }
    .mk-chip { min-height: 50px; padding: 12px 14px; }

    #product-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 14px !important;
    }

    .product-card .p-5 { padding: 14px 14px 16px !important; }
    .product-card p.text-xl.font-bold.text-blue-600 { font-size: 16px !important; }
    .product-card span.px-4.py-2.bg-blue-600 { padding: 8px 12px !important; font-size: 12px !important; }
  }

  .acc-mk-filter {
    position: relative;
    z-index: 40;
    margin: 0 auto 32px;
  }

  .acc-mk-filter__panel {
    border-radius: 20px;
    background: rgba(255, 255, 255, .92);
    border: 1px solid #E2E8F0;
    padding: var(--mk-space-2) var(--mk-space-3);
    box-shadow: 0 4px 20px rgba(2, 6, 23, .05), 0 0 0 1px rgba(255, 255, 255, .6);
    backdrop-filter: blur(12px);
    position: relative;
    overflow: hidden;
  }

  .acc-mk-filter__panel::before {
    content: '';
    position: absolute;
    left: -1px;
    top: -1px;
    bottom: -1px;
    width: 6px;
    background: linear-gradient(180deg, var(--mk-blue), rgba(37, 99, 235, .15));
    opacity: .95;
  }

  .acc-mk-filter,
  #acc-grid-container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 16px;
  }


  .acc-mk-filter__form {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    align-items: end;
  }

  .acc-mk-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 260px;
    flex: 1 1 260px;
  }

  .acc-mk-label {
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 12px;
    letter-spacing: .2px;
    color: rgba(15, 23, 42, .78);
    text-transform: uppercase;
  }

  .acc-custom-select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%232563EB' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.6' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
    background-position: right 14px center;
    background-repeat: no-repeat;
    background-size: 18px;
    padding: 10px 44px 10px 14px;
    appearance: none;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    font-family: var(--font-heading);
    font-weight: 600;
    color: #0F172A;
    background-color: #FFFFFF;
    transition: var(--mk-transition-fast);
    width: 100%;
  }

  .acc-custom-select:focus {
    outline: none;
    border-color: #2563EB;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
  }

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
    position: relative;
    min-height: 40px;
    padding: 8px 20px;
    border-radius: 20px;
    border: 2px solid #e5e7eb;
    background: #ffffff;
    color: #374151;
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 14px;
    line-height: 1.2;
    white-space: nowrap;
    transition: all 0.2s cubic-bezier(0.2, 0.8, 0.2, 1);
    cursor: pointer;
    user-select: none;
    text-decoration: none;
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
    border-color: #2563EB;
    box-shadow: 0 8px 24px rgba(37, 99, 235, .18), 0 0 0 1px rgba(37, 99, 235, .1);
    background: #f8fafc;
    color: #1e40af;
  }

  .acc-mk-chip:hover:not(.is-active)::before {
    width: 100%;
    height: 100%;
  }

  .acc-mk-chip.is-active {
    background: linear-gradient(135deg, #2563EB, #1d4ed8);
    border-color: #2563EB;
    box-shadow: 0 8px 24px rgba(37, 99, 235, .25), 0 0 0 2px rgba(37, 99, 235, .2);
    color: #ffffff;
    font-weight: 700;
    transform: scale(1.05);
  }

  .acc-mk-chip.is-active::before {
    display: none;
  }

  .acc-mk-chip.is-loading {
    pointer-events: none;
    opacity: .75;
  }

  /*
  .acc-mk-chip.is-loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 16px;
    height: 16px;
    margin: -8px 0 0 -8px;
    border: 2px solid transparent;
    border-top-color: #2563EB;
    border-radius: 50%;
    animation: acc-spin 0.8s linear infinite;
  }
  */

  @keyframes acc-spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }

  @media (max-width: 768px) {
    .acc-mk-filter__form { flex-direction: column; align-items: stretch; }
    .acc-mk-field { min-width: auto; }
    .acc-mk-chip { min-height: 44px; padding: 10px 16px; font-size: 12px; }
    .acc-mk-chip.is-active { transform: scale(1.03); }
    
    /* Enhance mobile responsiveness */
    .acc-mk-filter__panel {
      padding: var(--mk-space-1) var(--mk-space-2);
    }
    
    .acc-mk-filter__form {
      gap: 12px;
    }
    
    .acc-mk-subcats {
      margin-top: 12px;
      gap: 8px;
    }
    
    .acc-mk-chip {
      min-height: 36px;
      padding: 6px 16px;
      font-size: 13px;
    }
    
    .acc-mk-chip:hover:not(.is-active) {
      transform: translateY(-1px) scale(1.02);
    }
  }
  
  @media (max-width: 480px) {
    .acc-mk-filter {
      padding: 0 8px;
    }
    
    .acc-mk-filter__panel {
      padding: 12px;
      border-radius: 16px;
    }
    
    .acc-mk-filter__form {
      gap: 8px;
    }
    
    .acc-mk-field {
      min-width: auto;
      flex: 1 1 100%;
    }
    
    .acc-mk-subcats {
      margin-top: 8px;
      gap: 6px;
      padding: 2px 2px 8px;
    }
    
    .acc-mk-chip {
      min-height: 34px;
      padding: 6px 14px;
      font-size: 12px;
      border-radius: 17px;
    }
    
    .acc-mk-chip.is-active {
      transform: scale(1.02);
    }
    
    #acc-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
      padding: 16px 0;
    }
    
    #acc-grid .product-card {
      border-radius: 12px;
    }
    
    #acc-grid .product-card .relative.h-48 {
      height: 120px !important;
    }
    
    #acc-grid .product-card .p-5 {
      padding: 12px !important;
    }
    
    #acc-grid .product-card h3 {
      font-size: 12px;
      min-height: 28px;
    }
    
    #acc-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 16px;
    }
    
    #acc-grid .product-card span.px-4.py-2.bg-blue-600 {
      padding: 8px 16px;
      font-size: 11px;
    }

</style>

<?php if ($images): ?>
    <style>
        .main-swiper .swiper-pagination-bullet {
            background: #e5e7eb !important;
            opacity: 1 !important;
            width: 12px !important;
            height: 12px !important;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            border: 1px solid #f3f4f6 !important;
            margin: 0 4px !important;
        }
        .main-swiper .swiper-pagination-bullet-active {
            background: linear-gradient(to right, #0033A0, #0066CC, #E60012) !important;
            width: 40px !important;
            border-radius: 6px !important;
            border-color: transparent !important;
            box-shadow: 0 4px 12px rgba(0, 51, 160, 0.2) !important;
        }
        .main-swiper .swiper-button-next,
        .main-swiper .swiper-button-prev {
            width: 56px;
            height: 56px;
            background: white;
            border-radius: 50%;
            color: #0B1220;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .main-swiper .swiper-button-next:after,
        .main-swiper .swiper-button-prev:after {
            font-size: 18px;
            font-weight: bold;
        }
        .main-swiper .swiper-button-next:hover,
        .main-swiper .swiper-button-prev:hover {
            transform: scale(1.1);
            background: #0033A0;
            color: white;
        }
    </style>

    <section class="relative pt-20 pb-12 md:pt-28 md:pb-20 overflow-hidden bg-white">
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-blue-500/5 rounded-full blur-[100px] -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-red-500/5 rounded-full blur-[100px] translate-x-1/2 translate-y-1/2"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4">
            <div class="swiper main-swiper !overflow-visible">
                <div class="swiper-wrapper">
                    <?php foreach ($images as $image): ?>
                        <div class="swiper-slide h-auto">
                            <div class="group relative rounded-[1.5rem] md:rounded-[2rem] overflow-hidden transition-all duration-700 shadow-xl h-full flex flex-col">
                                <div class="relative overflow-hidden">
                                    <img src="<?php echo esc_url($image['url']); ?>" 
                                         alt="<?php echo esc_attr($image['alt']); ?>" 
                                         class="w-full h-auto block group-hover:scale-105 transition-all duration-1000" 
                                         loading="lazy">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/10 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (count($images) > 1): ?>
                <div class="flex justify-center items-center gap-8 mt-12">
                    <div class="swiper-pagination !relative !bottom-0 !mt-0 !w-auto"></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const mainSwiper = new Swiper('.main-swiper', {
            loop: true,
            autoplay: {
                delay: 1700,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            slidesPerView: 1,
            spaceBetween: 0,
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            }
        });
          var swiper = new Swiper('.leaflet-slider', {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    breakpoints: {
      640: { 
        slidesPerView: 2,
        spaceBetween: 15
      },
      768: { 
        slidesPerView: 3,
        spaceBetween: 20
      },
      1024: { 
        slidesPerView: 4,
        spaceBetween: 24
      }
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev'
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      dynamicBullets: true
    },
    autoplay: {
      delay: 3000,
      disableOnInteraction: false
    }
  });
    });
    </script>
<?php endif; ?>

<section class="relative py-16 lg:py-24 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-indigo-50">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%230D1C8C" fill-opacity="0.03"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4">
        <div class="space-y-4 mb-12">
            <div class="inline-flex items-center gap-3 px-4 py-2.5 rounded-2xl glass-morphism-gray group transition-all duration-300 ring-1 ring-white/10">
                <div class="relative flex items-center">
                    <div class="w-2.5 h-2.5 rotate-45 transition-transform duration-300 group-hover:scale-110" style="background-color: #E60012; box-shadow: 0 0 8px rgba(230,0,18,0.3);"></div>
                    <div class="absolute -inset-1 rotate-45 border border-red-500 border-opacity-20 animate-pulse"></div>
                </div>
                <span class="font-bold uppercase" style="font-family: var(--font-hero); font-size: 11px; letter-spacing: 0.2em; color: #0033A0;">
                    Selamat Datang di Dealer Resmi Yamaha Mekar Motor
                </span>
            </div>
            <h2 class="text-3xl lg:text-4xl xl:text-5xl font-extrabold text-gray-900 leading-tight uppercase tracking-tight" style="font-family: var(--font-hero);">
                SALAM <span class="bg-clip-text text-transparent whitespace-nowrap" style="background-image: linear-gradient(to right, #0033A0, #0066CC, #0033A0); -webkit-background-clip: text; color: transparent;">Semakin Di Depan</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-11 gap-12 lg:gap-16 items-center">
            
            <div class="lg:col-span-5 space-y-8">
                <div class="prose prose-lg prose-gray max-w-none">
                    <?php echo apply_filters('the_content', get_field('custom_deskripsi')); ?>
                </div>
                
                <style>
                    .glass-social-btn {
                        background: rgba(31, 41, 55, 0.12) !important;
                        backdrop-filter: blur(20px) !important;
                        -webkit-backdrop-filter: blur(20px) !important;
                        border: 1px solid rgba(255, 255, 255, 0.2) !important;
                        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
                        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1) !important;
                        outline: 1px solid rgba(255, 255, 255, 0.05) !important;
                    }
                    .glass-social-btn:hover {
                        background: rgba(31, 41, 55, 0.2) !important;
                        transform: translateY(-8px) scale(1.05) !important;
                        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2) !important;
                        border-color: rgba(255, 255, 255, 0.4) !important;
                    }
                    
                    /* Warna Utama Ikon (Bukan lagi saat hover saja) */
                    .btn-youtube i { color: #FF0000 !important; }
                    .btn-instagram i { color: #E4405F !important; }
                    .btn-tiktok i { color: #000000 !important; }
                    .btn-facebook i { color: #1877F2 !important; }

                    /* Efek Glow tambahan saat Hover */
                    .btn-youtube:hover { box-shadow: 0 10px 25px rgba(255, 0, 0, 0.2) !important; }
                    .btn-instagram:hover { box-shadow: 0 10px 25px rgba(228, 64, 95, 0.2) !important; }
                    .btn-tiktok:hover { box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important; }
                    .btn-facebook:hover { box-shadow: 0 10px 25px rgba(24, 119, 242, 0.2) !important; }
                    
                    .glass-tooltip {
                        background: rgba(17, 24, 39, 0.95) !important;
                        backdrop-filter: blur(8px) !important;
                        color: white !important;
                        padding: 5px 14px !important;
                        border-radius: 9999px !important;
                        font-size: 10px !important;
                        font-weight: 800 !important;
                        letter-spacing: 0.15em !important;
                        position: absolute !important;
                        top: -45px !important;
                        left: 50% !important;
                        transform: translateX(-50%) translateY(10px) !important;
                        opacity: 0 !important;
                        transition: all 0.3s cubic-bezier(0.18, 0.89, 0.32, 1.28) !important;
                        pointer-events: none !important;
                        white-space: nowrap !important;
                        z-index: 20 !important;
                        border: 1px solid rgba(255,255,255,0.1) !important;
                    }
                    .glass-social-btn:hover .glass-tooltip {
                        opacity: 1 !important;
                        transform: translateX(-50%) translateY(0) !important;
                    }
                </style>

                <div class="space-y-4">
                    <p class="text-sm font-bold uppercase tracking-widest text-gray-400" style="font-family: var(--font-hero);">Ikuti Sosial Media Kami</p>
                    <div class="flex flex-wrap gap-3">
                        <!-- YouTube -->
                        <a href="https://www.youtube.com/@yamahamekarmotorofficial" target="_blank" rel="noopener noreferrer"
                           class="glass-social-btn btn-youtube relative flex items-center justify-center w-14 h-14 rounded-full">
                            <i class="fa-brands fa-youtube text-2xl z-10"></i>
                            <span class="glass-tooltip">YOUTUBE</span>
                        </a>
                        
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/yamahamekarmotor/" target="_blank" rel="noopener noreferrer"
                           class="glass-social-btn btn-instagram relative flex items-center justify-center w-14 h-14 rounded-full">
                            <i class="fa-brands fa-instagram text-2xl z-10"></i>
                            <span class="glass-tooltip">INSTAGRAM</span>
                        </a>

                        <!-- TikTok -->
                        <a href="https://www.tiktok.com/@yamahamekarmotor" target="_blank" rel="noopener noreferrer"
                           class="glass-social-btn btn-tiktok relative flex items-center justify-center w-14 h-14 rounded-full">
                            <i class="fa-brands fa-tiktok text-2xl z-10"></i>
                            <span class="glass-tooltip">TIKTOK</span>
                        </a>

                        <!-- Facebook -->
                        <a href="https://www.facebook.com/yamahamekarmotor" target="_blank" rel="noopener noreferrer"
                           class="glass-social-btn btn-facebook relative flex items-center justify-center w-14 h-14 rounded-full">
                            <i class="fa-brands fa-facebook text-2xl z-10"></i>
                            <span class="glass-tooltip">FACEBOOK</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 relative lg:-mt-28">
                <?php if(get_field('youtube_url')): ?>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border-white/20 group transition-all duration-500">
                        <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/20 to-indigo-600/20 z-10 pointer-events-none"></div>
                        <div class="relative w-full" style="padding-bottom: 56.25%;">
                            <iframe class="absolute top-0 left-0 w-full h-full"
                                src="<?php echo str_replace('watch?v=', 'embed/', get_field('youtube_url')); ?>"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                loading="lazy"
                                title="Video Yamaha Mekar Motor">
                            </iframe>
                        </div>

                        <div class="absolute -top-4 -right-4 w-24 h-24 rounded-full opacity-10 blur-2xl pointer-events-none" style="background-color: #0033A0;"></div>
                        <div class="absolute -bottom-4 -left-4 w-32 h-32 rounded-full opacity-10 blur-2xl pointer-events-none" style="background-color: #E60012;"></div>
                    </div>
                <?php else: ?>
                    <div class="relative rounded-2xl bg-gradient-to-br from-gray-100 to-gray-200 p-12 text-center">
                        <div class="relative z-10">
                            <div class="w-24 h-24 mx-auto mb-6 bg-white rounded-full flex items-center justify-center shadow-lg">
                                <i class="fi fi-rr-play-circle text-4xl text-gray-400"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Video Segera Hadir</h3>
                            <p class="text-gray-500">Kunjungi channel YouTube kami untuk konten terbaru</p>
                        </div>

                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-200 to-indigo-200 rounded-full opacity-30 blur-2xl"></div>
                        <div class="absolute bottom-0 left-0 w-40 h-40 bg-gradient-to-br from-red-200 to-red-300 rounded-full opacity-30 blur-2xl"></div>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</section>



<div class="w-11/12 h-px bg-gray-500 mt-20 mx-auto"></div>

<section class="py-10">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <div class="inline-flex rounded-full bg-gray-100 p-1" role="tablist" aria-label="Produk Tabs">
                <button id="tab-motor" role="tab" aria-selected="true" aria-controls="motor-panel" class="px-4 py-2 text-sm font-semibold rounded-full bg-white text-blue-700 shadow">Motor</button>
                <button id="tab-accessories" role="tab" aria-selected="false" aria-controls="accessories-panel" class="px-4 py-2 text-sm font-semibold rounded-full text-gray-700">Accessories</button>
            </div>
        </div>

        <div id="tab-content">
            <div id="motor-panel" role="tabpanel" aria-labelledby="tab-motor">
                <?php
                $kategori_terms = get_terms([
                    'taxonomy' => 'kategori_produk',
                    'hide_empty' => true,
                ]);
                $subkategori_terms = get_terms([
                    'taxonomy' => 'subkategori_produk',
                    'hide_empty' => true,
                ]);
                $valid_kategori_slugs = wp_list_pluck($kategori_terms, 'slug');
                $valid_subkategori_slugs = wp_list_pluck($subkategori_terms, 'slug');

                $requested_kategori = isset($_GET['kategori_produk']) ? sanitize_text_field($_GET['kategori_produk']) : null;
                $requested_subkategori = isset($_GET['subkategori_produk']) ? sanitize_text_field($_GET['subkategori_produk']) : null;
                $has_kategori = $requested_kategori && in_array($requested_kategori, $valid_kategori_slugs, true);
                $has_subkategori = $requested_subkategori && in_array($requested_subkategori, $valid_subkategori_slugs, true);

                if (!$has_kategori && !$has_subkategori) {
                    $best_kat = '';
                    $best_sub = '';
                    $max_count = 0;

                    foreach ($kategori_terms as $kat) {
                        foreach ($subkategori_terms as $sub) {
                            $query = new WP_Query([
                                'post_type' => 'motor',
                                'posts_per_page' => -1,
                                'fields' => 'ids',
                                'no_found_rows' => false,
                                'update_post_meta_cache' => false,
                                'update_post_term_cache' => false,
                                'tax_query' => [
                                    'relation' => 'AND',
                                    ['taxonomy' => 'kategori_produk', 'field' => 'slug', 'terms' => [$kat->slug]],
                                    ['taxonomy' => 'subkategori_produk', 'field' => 'slug', 'terms' => [$sub->slug]],
                                ]
                            ]);
                            $total = $query->found_posts;

                            if ($total > $max_count) {
                                $max_count = $total;
                                $best_kat = $kat->slug;
                                $best_sub = $sub->slug;
                            }
                        }
                    }

                    $current_kategori = $best_kat ?: (!empty($valid_kategori_slugs) ? $valid_kategori_slugs[0] : '');
                    $current_subkategori = $best_sub ?: (!empty($valid_subkategori_slugs) ? $valid_subkategori_slugs[0] : '');
                } else {
                    $current_kategori = $has_kategori ? $requested_kategori : '';
                    $current_subkategori = $has_subkategori ? $requested_subkategori : '';
                    
                    if ($has_kategori && !$has_subkategori && !empty($valid_subkategori_slugs)) {
                        $current_subkategori = $valid_subkategori_slugs[0];
                    } elseif (!$has_kategori && $has_subkategori && !empty($valid_kategori_slugs)) {
                        $current_kategori = $valid_kategori_slugs[0];
                    }
                }

                $can_query = !empty($current_kategori) && !empty($current_subkategori);
                ?>

                <div class="mk-filter-sentinel"></div>
                <div class="mk-filter">
                  <div class="mk-filter__panel">
                    <div class="mk-filter__top">
                      <div class="mk-field">
                        <label for="kategori-select" class="mk-label">Jenis Motor</label>
                        <div class="custom-dropdown" id="kategori-dropdown">
                        <button type="button" class="custom-dropdown-trigger" aria-haspopup="listbox" aria-expanded="false">
                          <span class="custom-dropdown-value"><?php echo esc_html($current_kategori ? get_term_by('slug', $current_kategori, 'kategori_produk')->name : 'Pilih Jenis Motor'); ?></span>
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .754.366 1 1 0 0 1 .366.754l-4.796 5.48a1 1 0 0 1-1.398.002z"/>
                          </svg>
                        </button>
                        <ul class="custom-dropdown-menu" role="listbox" hidden>
                          <?php foreach ($kategori_terms as $term): ?>
                            <li role="option" data-value="<?php echo esc_attr($term->slug); ?>"
                                data-url="<?php echo esc_url(add_query_arg([
                                  'kategori_produk' => $term->slug,
                                  'subkategori_produk' => $current_subkategori ?: (!empty($valid_subkategori_slugs) ? $valid_subkategori_slugs[0] : '')
                                ], site_url('/motor/'))); ?>"
                                class="<?php echo $current_kategori === $term->slug ? 'active' : ''; ?>">
                              <?php echo esc_html($term->name); ?>
                            </li>
                          <?php endforeach; ?>
                        </ul>
                      </div>
                      </div>
                    </div>

                    <div id="subkategori-container" class="mk-subcats">
                      <?php 
                      function render_front_page_subkategori_icons($terms, $current_kategori, $current_subkategori, $valid_kategori_slugs) {
                          // Filter subkategori yang memiliki produk untuk kategori ini
                          $relevant_subkategories = [];
                          if (!empty($current_kategori)) {
                              foreach ($terms as $sub) {
                                  $has_items = get_posts([
                                      'post_type' => 'motor',
                                      'posts_per_page' => 1,
                                      'fields' => 'ids',
                                      'tax_query' => [
                                          'relation' => 'AND',
                                          ['taxonomy' => 'kategori_produk', 'field' => 'slug', 'terms' => $current_kategori],
                                          ['taxonomy' => 'subkategori_produk', 'field' => 'slug', 'terms' => $sub->slug]
                                      ]
                                  ]);
                                  
                                  if ($has_items) {
                                      $relevant_subkategories[] = $sub;
                                  }
                              }
                          } else {
                              // Jika tidak ada kategori, tampilkan semua subkategori yang memiliki produk
                              foreach ($terms as $sub) {
                                  $has_items = get_posts([
                                      'post_type' => 'motor',
                                      'posts_per_page' => 1,
                                      'fields' => 'ids',
                                      'tax_query' => [
                                          ['taxonomy' => 'subkategori_produk', 'field' => 'slug', 'terms' => $sub->slug]
                                      ]
                                  ]);
                                  
                                  if ($has_items) {
                                      $relevant_subkategories[] = $sub;
                                  }
                              }
                          }
                          
                          // Render hanya subkategori yang relevan
                          foreach ($relevant_subkategories as $term):
                              $active = ($current_subkategori === $term->slug);
                              $link = add_query_arg([
                                  'kategori_produk' => $current_kategori,
                                  'subkategori_produk' => $term->slug
                              ], site_url('/motor/'));
                              ?>
                              <a href="<?php echo esc_url($link); ?>"
                                 data-subkategori="<?php echo esc_attr($term->slug); ?>"
                                 class="mk-chip <?php echo $active ? 'is-active' : ''; ?>">
                                <span><?php echo esc_html($term->name); ?></span>
                              </a>
                          <?php endforeach;
                      }
                      render_front_page_subkategori_icons($subkategori_terms, $current_kategori, $current_subkategori, $valid_kategori_slugs); 
                      ?>
                    </div>
                  </div>
                </div>

                <section class="mk-results">
                  <div class="mk-results__head">
                  </div>

                  <div id="motor-grid-container">
                  <?php if ($can_query): ?>
                    <?php
                    $args = [
                      'post_type' => 'motor',
                      'posts_per_page' => -1,
                      'tax_query' => [
                        'relation' => 'AND',
                        ['taxonomy' => 'kategori_produk', 'field' => 'slug', 'terms' => $current_kategori],
                        ['taxonomy' => 'subkategori_produk', 'field' => 'slug', 'terms' => $current_subkategori],
                      ],
                    ];
                    $query = new WP_Query($args);

                    if ($query->have_posts()): ?>
                      <div class="motor-grid" id="motor-grid">
                        <?php while ($query->have_posts()): $query->the_post(); ?>
                          <?php render_motor_product_card(); ?>
                        <?php endwhile; ?>
                      </div>

                      <?php
                      // Tambahkan section 360 viewer besar di sini (di bawah grid motor)
                      if (!empty($current_subkategori)) {
                          $subkategori_term = get_term_by('slug', $current_subkategori, 'subkategori_produk');
                          if ($subkategori_term) {
                              $image_ids_string = get_term_meta($subkategori_term->term_id, '360_images', true);
                              if (!empty($image_ids_string)) {
                                  $image_ids = explode(',', $image_ids_string);
                                  if (!empty($image_ids)) { ?>
                                      <div class="mkp-360-container mt-12 mb-12 w-full">
                                          <div class="text-center mb-6">
                                              <h2 class="text-2xl font-bold text-gray-900" style="font-family: var(--font-heading);">
                                                  360° View: <?php echo esc_html($subkategori_term->name); ?>
                                              </h2>
                                              <p class="text-gray-600">Drag to rotate the view</p>
                                          </div>
                                          <div class="mkp-360-viewer-wrapper" style="position: relative; width: 100%; max-width: 800px; margin: 0 auto;">
                                              <div class="mkp-360-viewer loading" id="mkp-360-viewer-main" style="position: relative; width: 100%; height: 500px; background: #f8f9fa; border-radius: 20px; overflow: hidden; border: 2px solid #e9ecef; box-shadow: var(--mk-e1); touch-action: none;">
                                                  <div class="drag-instruction" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 10; background: rgba(0,0,0,0.5); color: white; padding: 10px 20px; border-radius: 30px; pointer-events: none; opacity: 0; transition: opacity 0.3s;">Drag to rotate</div>
                                                  <?php 
                                                  $image_count = 0;
                                                  foreach ($image_ids as $image_id) {
                                                      $image_url = wp_get_attachment_url($image_id);
                                                      if ($image_url) {
                                                          $is_first = ($image_count === 0) ? 'active' : '';
                                                          echo '<img src="' . esc_url($image_url) . '" alt="360 Image ' . ($image_count + 1) . '" class="mkp-360-image ' . $is_first . '" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain; display: ' . ($is_first ? 'block' : 'none') . ';" loading="lazy">';
                                                          $image_count++;
                                                      }
                                                  } 
                                                  ?>
                                              </div>
                                          </div>
                                      </div>
                                      <script>
                                          if (typeof initialize360Viewers === 'function') {
                                              initialize360Viewers();
                                          }
                                      </script>
                                  <?php }
                              }
                          }
                      }
                      ?>
                    <?php else: ?>
                      <div class="text-center py-12">
                        <p class="text-gray-600">Tidak ada motor tersedia untuk kombinasi ini.</p>
                      </div>
                    <?php endif;
                    wp_reset_postdata();
                    ?>
                  <?php else: ?>
                    <?php
                    // Show initial grid with best combination
                    $initial_args = [
                      'post_type' => 'motor',
                      'posts_per_page' => 8, // Limit for better performance
                      'tax_query' => [
                        'relation' => 'AND',
                        ['taxonomy' => 'kategori_produk', 'field' => 'slug', 'terms' => $current_kategori],
                        ['taxonomy' => 'subkategori_produk', 'field' => 'slug', 'terms' => $current_subkategori],
                      ],
                    ];
                    $initial_query = new WP_Query($initial_args);
                    
                    if ($initial_query->have_posts()): ?>
                      <div class="motor-grid" id="motor-grid">
                        <?php while ($initial_query->have_posts()): $initial_query->the_post(); ?>
                          <?php render_motor_product_card(); ?>
                        <?php endwhile; ?>
                      </div>
                    <?php else: ?>
                      <div class="text-center py-12">
                        <p class="text-gray-600">Silakan pilih kategori dan subkategori terlebih dahulu.</p>
                      </div>
                    <?php endif;
                    wp_reset_postdata();
                    ?>
                  <?php endif; ?>
                  </div>
                </section>
            </div>

            <div id="accessories-panel" role="tabpanel" aria-labelledby="tab-accessories" class="hidden">
                <?php
                $acc_kategori_terms = get_terms([
                    'taxonomy' => 'kategori_accessories',
                    'hide_empty' => false,
                    'fields' => 'all'
                ]);
                $acc_subkategori_terms = get_terms([
                    'taxonomy' => 'subkategori_accessories',
                    'hide_empty' => false,
                    'fields' => 'all'
                ]);
                $acc_valid_kategori_slugs = wp_list_pluck($acc_kategori_terms, 'slug');
                $acc_valid_subkategori_slugs = wp_list_pluck($acc_subkategori_terms, 'slug');

                $acc_best_kategori = '';
                $acc_max_count = 0;

                foreach ($acc_kategori_terms as $kat) {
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

                    if ($total > $acc_max_count) {
                        $acc_max_count = $total;
                        $acc_best_kategori = $kat->slug;
                    }
                }

                // Handle URL parameters like motor section
                $acc_requested_kategori = isset($_GET['kategori_accessories']) ? sanitize_text_field($_GET['kategori_accessories']) : null;
                $acc_requested_subkategori = isset($_GET['subkategori_accessories']) ? sanitize_text_field($_GET['subkategori_accessories']) : null;
                $acc_has_kategori = $acc_requested_kategori && in_array($acc_requested_kategori, $acc_valid_kategori_slugs, true);
                $acc_has_subkategori = $acc_requested_subkategori && in_array($acc_requested_subkategori, $acc_valid_subkategori_slugs, true);

                if ($acc_has_kategori) {
                    $acc_current_kategori = $acc_requested_kategori;
                } else {
                    $acc_current_kategori = $acc_best_kategori ?: (!empty($acc_valid_kategori_slugs) ? $acc_valid_kategori_slugs[0] : '');
                }

                // Always set a subkategori if kategori is selected
                if (!empty($acc_current_kategori)) {
                    if ($acc_has_subkategori) {
                        $acc_current_subkategori = $acc_requested_subkategori;
                    } else {
                        // Default to empty (Semua) if no subkategori requested
                        $acc_current_subkategori = '';
                    }
                } else {
                    $acc_current_subkategori = '';
                }

                $show_acc_products = !empty($acc_current_kategori);
                ?>
                <div class="acc-mk-filter">
                  <div class="acc-mk-filter__panel">
                    <form class="acc-mk-filter__form" role="search" aria-label="Filter accessories by category">
                      <div class="acc-mk-field">
                        <label for="acc-kategori-select" class="acc-mk-label">Jenis</label>
                        <select id="acc-kategori-select" class="acc-custom-select" aria-label="Pilih kategori accessories">
                          <?php foreach ($acc_kategori_terms as $term): ?>
                            <option value="<?php echo esc_attr($term->slug); ?>" 
                                    <?php selected($acc_current_kategori, $term->slug); ?>
                                    data-url="<?php echo esc_url(add_query_arg([
                                      'kategori_accessories' => $term->slug,
                                      'subkategori_accessories' => $acc_current_subkategori ?: ($acc_valid_subkategori_slugs[0] ?? '')
                                    ], site_url('/accessories/'))); ?>">
                              <?php echo esc_html($term->name); ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                    </form>

                    <?php
                    $acc_relevant_subkategories = [];
                    if (!empty($acc_current_kategori)) {
                        // Optimization: Get all post IDs in this category first
                        $acc_post_ids = get_posts([
                            'post_type' => 'accessories',
                            'posts_per_page' => -1,
                            'fields' => 'ids',
                            'tax_query' => [
                                [
                                    'taxonomy' => 'kategori_accessories',
                                    'field' => 'slug',
                                    'terms' => $acc_current_kategori
                                ]
                            ]
                        ]);

                        if (!empty($acc_post_ids)) {
                            // Get subcategories used by these posts
                            $acc_relevant_subkategories = get_terms([
                                'taxonomy' => 'subkategori_accessories',
                                'object_ids' => $acc_post_ids,
                            ]);
                        }
                    }
                    ?>

                    <?php if (!empty($acc_relevant_subkategories)): ?>
                      <div class="acc-mk-subcats" id="acc-subkategori-container" role="tablist" aria-label="Subkategori accessories">
                        <button class="acc-mk-chip <?php echo empty($acc_current_subkategori) ? 'is-active' : ''; ?>" 
                                data-acc-subkategori="" 
                                role="tab" 
                                aria-selected="<?php echo empty($acc_current_subkategori) ? 'true' : 'false'; ?>"
                                tabindex="<?php echo empty($acc_current_subkategori) ? '0' : '-1'; ?>">
                          <span>Semua</span>
                        </button>
                        <?php foreach ($acc_relevant_subkategories as $term): 
                          $acc_active = ($acc_current_subkategori === $term->slug);
                          ?>
                          <button type="button"
                             data-acc-subkategori="<?php echo esc_attr($term->slug); ?>"
                             class="acc-mk-chip <?php echo $acc_active ? 'is-active' : ''; ?>"
                             role="tab"
                             aria-selected="<?php echo $acc_active ? 'true' : 'false'; ?>"
                             tabindex="<?php echo $acc_active ? '0' : '-1'; ?>">
                            <span><?php echo esc_html($term->name); ?></span>
                          </button>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
                <div id="acc-grid-container">
                    <?php if ($show_acc_products): ?>
                        <?php
                        $args = [
                            'post_type' => 'accessories',
                            'posts_per_page' => 9,
                            'tax_query' => [
                              'relation' => 'AND',
                            ],
                        ];
                        
                        $args['tax_query'][] = ['taxonomy' => 'kategori_accessories', 'field' => 'slug', 'terms' => $acc_current_kategori];
                        
                        if (!empty($acc_current_subkategori)) {
                          $args['tax_query'][] = ['taxonomy' => 'subkategori_accessories', 'field' => 'slug', 'terms' => $acc_current_subkategori];
                        }
                        $query = new WP_Query($args);
                        if ($query->have_posts()): ?>
                            <div id="acc-grid">
                                <?php while ($query->have_posts()): $query->the_post(); ?>
                                    <?php render_accessories_product_card(); ?>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-12">
                                <p class="text-gray-600">Tidak ada accessories tersedia untuk kombinasi ini.</p>
                            </div>
                        <?php endif; wp_reset_postdata(); ?>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <p class="text-gray-600">Silakan pilih kategori terlebih dahulu.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom Styles -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabMotor = document.getElementById('tab-motor');
  const tabAcc = document.getElementById('tab-accessories');
  const motorBlock = document.getElementById('motor-panel');
  const accBlock = document.getElementById('accessories-panel');
  function switchTab(target) {
    if (target === 'motor') {
      motorBlock.classList.remove('hidden');
      accBlock.classList.add('hidden');
      tabMotor.classList.add('bg-white','text-blue-700','shadow');
      tabAcc.classList.remove('bg-white','text-blue-700','shadow');
      tabMotor.setAttribute('aria-selected','true');
      tabAcc.setAttribute('aria-selected','false');
      console.log('Tab motor active');
    } else {
      accBlock.classList.remove('hidden');
      motorBlock.classList.add('hidden');
      tabAcc.classList.add('bg-white','text-blue-700','shadow');
      tabMotor.classList.remove('bg-white','text-blue-700','shadow');
      tabMotor.setAttribute('aria-selected','false');
      tabAcc.setAttribute('aria-selected','true');
      console.log('Tab accessories active');
    }
  }
  tabMotor.addEventListener('click', function() { switchTab('motor'); });
  tabAcc.addEventListener('click', function() { switchTab('accessories'); });
  const motorKategoriSelect = document.getElementById('motor-kategori-select');
  const motorSubLinks = document.querySelectorAll('[data-motor-subkategori]');
  const motorGridContainer = document.getElementById('motor-grid-container');

  const motorDropdown = document.getElementById('kategori-dropdown');
  const motorTrigger = motorDropdown ? motorDropdown.querySelector('.custom-dropdown-trigger') : null;
  const motorMenu = motorDropdown ? motorDropdown.querySelector('.custom-dropdown-menu') : null;
  const motorOptions = motorMenu ? motorDropdown.querySelectorAll('li') : null;
  
  const motorSubkategoriLinks = document.querySelectorAll('[data-subkategori]');
  
  // Motor state management like accessories
  const motorState = {
    kategori: '',
    subkategori: '',
    isLoading: false
  };

  const motorElements = {
    kategoriDropdown: motorDropdown,
    kategoriTrigger: motorTrigger,
    kategoriMenu: motorMenu,
    kategoriOptions: motorOptions,
    subkategoriContainer: document.getElementById('subkategori-container'),
    productGridContainer: motorGridContainer
  };

  if (!motorElements.productGridContainer) return;

  // Initialize motor state from PHP values or URL parameters
  const motorUrlParams = new URLSearchParams(window.location.search);
  const motorUrlKategori = motorUrlParams.get('kategori_produk');
  const motorUrlSubkategori = motorUrlParams.get('subkategori_produk');
  
  // Get PHP computed values from data attributes or hidden inputs
  const motorCurrentKategori = '<?php echo esc_js($current_kategori ?? ''); ?>';
  const motorCurrentSubkategori = '<?php echo esc_js($current_subkategori ?? ''); ?>';
  
  // Priority: URL params > PHP computed > empty
  if (motorUrlKategori) {
    motorState.kategori = motorUrlKategori;
  } else if (motorCurrentKategori) {
    motorState.kategori = motorCurrentKategori;
  }
  
  if (motorUrlSubkategori) {
    motorState.subkategori = motorUrlSubkategori;
  } else if (motorCurrentSubkategori) {
    motorState.subkategori = motorCurrentSubkategori;
  }

  // Initialize motor state from dropdown value (fallback)
  if (!motorState.kategori && motorElements.kategoriOptions) {
    const activeOption = Array.from(motorElements.kategoriOptions).find(opt => opt.classList.contains('active'));
    if (activeOption) {
      motorState.kategori = activeOption.dataset.value || '';
    }
  }

  if (motorTrigger && motorElements.kategoriOptions && motorElements.kategoriOptions.length > 0) {

    motorTrigger.querySelector('.custom-dropdown-value').textContent = 'Pilih Kategori';

    motorElements.kategoriOptions.forEach(opt => opt.classList.remove('active'));
  }

  function updateMotorSubkategoriActiveState(activeSubkategori) {
    motorSubkategoriLinks.forEach(link => {
      const linkSubkategori = link.dataset.subkategori;
      if (linkSubkategori === activeSubkategori) {
        link.classList.add('is-active');
      } else {
        link.classList.remove('is-active');
      }
    });
  }

  function updateMotorURL(kategori, subkategori) {
    return;
}

  function fetchMotorSubkategoriOptions() {
    if (!motorState.kategori) return Promise.resolve();
    
    const formData = new FormData();
    formData.append('action', 'get_motor_subkategori_options');
    formData.append('kategori_produk', motorState.kategori);
    formData.append('current_subkategori', motorState.subkategori || '');
    formData.append('nonce', '<?php echo wp_create_nonce("filter_motor_nonce"); ?>');

    return fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.ok ? response.text() : Promise.reject())
    .then(text => {
      try {
        const data = JSON.parse(text);
        if (data.success && data.data.html && motorElements.subkategoriContainer) {
          // Update the container HTML
          motorElements.subkategoriContainer.outerHTML = data.data.html;
          
          // Re-reference the container (important!)
          motorElements.subkategoriContainer = document.getElementById('subkategori-container');
          
          // Re-bind subkategori events
          bindMotorSubkategoriEvents();
        }
      } catch (e) {
        console.error('Motor subkategori fetch error:', e);
      }
    });
  }

  function bindMotorSubkategoriEvents() {
    if (!motorElements.subkategoriContainer) return;

    // Event delegation for subkategori links
    motorElements.subkategoriContainer.addEventListener('click', function(e) {
      const link = e.target.closest('[data-subkategori]');
      if (!link) return;

      e.preventDefault();
      const subkategori = link.getAttribute('data-subkategori') || '';
      
      if (link.classList.contains('is-active')) {
        return;
      }

      const motorActiveOption = Array.from(motorElements.kategoriOptions).find(opt => opt.classList.contains('active'));
      const motorActiveKategori = motorActiveOption ? motorActiveOption.dataset.value : motorState.kategori;
      
      fetchMotorProducts(motorActiveKategori, subkategori);
    });
  }

  // Initial binding
  bindMotorSubkategoriEvents();

  function fetchMotorProducts(kategori = motorState.kategori, subkategori = motorState.subkategori) {
    const formData = new FormData();
    formData.append('action', 'filter_motor_products');
    formData.append('kategori_produk', kategori || '');
    formData.append('subkategori_produk', subkategori || '');
    formData.append('grid_id', 'motor-grid');
    formData.append('nonce', '<?php echo wp_create_nonce("filter_motor_nonce"); ?>');

    // Update state
    motorState.kategori = kategori;
    motorState.subkategori = subkategori;

    const oldHeight = motorElements.productGridContainer.offsetHeight;
    motorElements.productGridContainer.style.minHeight = oldHeight + 'px';
    motorElements.productGridContainer.innerHTML = `
      <div class="text-center py-8 w-full">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
    `;

    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        motorElements.productGridContainer.innerHTML = data.data.html;
        motorElements.productGridContainer.style.minHeight = '';

        updateMotorSubkategoriActiveState(subkategori);
        
        // Re-initialize 360 viewer after AJAX content is loaded
        if (typeof initialize360Viewers === 'function') {
          initialize360Viewers();
        }
      } else {
        motorElements.productGridContainer.innerHTML = '<div class="text-center py-8 text-red-600">Gagal memuat.</div>';
        motorElements.productGridContainer.style.minHeight = '';
      }
    })
    .catch(() => {
      motorElements.productGridContainer.innerHTML = '<div class="text-center py-8 text-red-600">Koneksi gagal.</div>';
      motorElements.productGridContainer.style.minHeight = '';
    });
  }

  if (motorTrigger && motorMenu) {

    motorTrigger.addEventListener('click', function(e) {
      e.stopPropagation();
      const isExpanded = motorTrigger.getAttribute('aria-expanded') === 'true';
      motorTrigger.setAttribute('aria-expanded', !isExpanded);
      motorMenu.hidden = isExpanded;
    });

    document.addEventListener('click', function(e) {
      if (!motorDropdown.contains(e.target)) {
        motorTrigger.setAttribute('aria-expanded', 'false');
        motorMenu.hidden = true;
      }
    });

    motorElements.kategoriOptions.forEach(option => {
      option.addEventListener('click', function(e) {
        e.preventDefault();
        const value = this.dataset.value;
        const url = this.dataset.url;

        motorTrigger.querySelector('.custom-dropdown-value').textContent = this.textContent;

        motorElements.kategoriOptions.forEach(opt => opt.classList.remove('active'));
        this.classList.add('active');

        motorTrigger.setAttribute('aria-expanded', 'false');
        motorMenu.hidden = true;

        // Reset subkategori when kategori changes
        motorState.subkategori = '';
        
        // Fetch relevant subkategori options
        fetchMotorSubkategoriOptions().then(() => {
          // Get first available subkategori or use empty
          const activeSubChip = document.querySelector('[data-subkategori].is-active');
          let currentSubkategori = activeSubChip ? activeSubChip.dataset.subkategori : '';

          if (!currentSubkategori) {
            const firstSubChip = document.querySelector('[data-subkategori]');
            currentSubkategori = firstSubChip ? firstSubChip.dataset.subkategori : '';
          }
          
          fetchMotorProducts(value, currentSubkategori);
        }).catch(() => {
          // Fallback if subkategori fetch fails
          const activeSubChip = document.querySelector('[data-subkategori].is-active');
          let currentSubkategori = activeSubChip ? activeSubChip.dataset.subkategori : '';

          if (!currentSubkategori) {
            const firstSubChip = document.querySelector('[data-subkategori]');
            currentSubkategori = firstSubChip ? firstSubChip.dataset.subkategori : '';
          }
          
          fetchMotorProducts(value, currentSubkategori);
        });

      });
    });

    motorTrigger.addEventListener('keydown', function(e) {
      if (e.key === 'ArrowDown' || e.key === 'Enter') {
        e.preventDefault();
        motorTrigger.click();
      }
    });
  }
  
  // Initialize motor products if we have initial state
  if (motorState.kategori) {
    fetchMotorProducts();
  }
  
  const accKategoriSelect = document.getElementById('acc-kategori-select');
  const accSubLinks = document.querySelectorAll('[data-acc-subkategori]');
  const accGridContainer = document.getElementById('acc-grid-container');
  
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

  // Initialize acc subkategori from URL or first available
  const urlParams = new URLSearchParams(window.location.search);
  const urlKategori = urlParams.get('kategori_accessories');
  const urlSubkategori = urlParams.get('subkategori_accessories');
  
  if (urlKategori) accState.kategori = urlKategori;
  if (urlSubkategori) accState.subkategori = urlSubkategori;

  function updateAccURL() {
    // Don't update URL for front-page accessories (like motor logic)
    return;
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
    }
  }

  function fetchAccProducts() {
    if (!accElements.productGridContainer) return;
    
    setAccLoading(true);

    const formData = new FormData();
    formData.append('action', 'filter_front_page_accessories');
    formData.append('kategori_accessories', accState.kategori);
    formData.append('subkategori_accessories', accState.subkategori || '');
    formData.append('nonce', '<?php echo wp_create_nonce("filter_accessories_nonce"); ?>');

    // Debug logging
    console.log('Fetching accessories products:', {
      kategori: accState.kategori,
      subkategori: accState.subkategori
    });

    const oldHeight = accElements.productGridContainer.offsetHeight;
    accElements.productGridContainer.style.minHeight = oldHeight + 'px';
    accElements.productGridContainer.innerHTML = `
      <div class="text-center py-8 w-full">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
    `;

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
    .finally(() => setAccLoading(false));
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
    formData.append('action', 'get_front_page_subkategori_options');
    formData.append('kategori_accessories', accState.kategori);
    formData.append('current_subkategori', accState.subkategori || '');
    formData.append('nonce', '<?php echo wp_create_nonce("filter_accessories_nonce"); ?>');

    return fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
      method: 'POST',
      body: formData
    })
    .then(r => r.ok ? r.text() : Promise.reject())
    .then(text => {
      try {
        const data = JSON.parse(text);
        if (data.success && data.data.html && accElements.subkategoriContainer) {
          // Update the container HTML
          accElements.subkategoriContainer.outerHTML = data.data.html;
          
          // Re-reference the container (important!)
          accElements.subkategoriContainer = document.getElementById('acc-subkategori-container');
          
          // Update active classes based on current state
          updateAccActiveClasses();
          
          // Re-bind events to the new elements
          bindAccSubkategoriEvents();
          
          return data;
        }
      } catch (e) { 
        console.error('Subkategori error:', e); 
        throw e;
      }
    })
    .catch((error) => {
      console.error('Failed to fetch subkategori options:', error);
      throw error;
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
});
</script>

<section>
  <?php get_template_part('content/contact/contact-page'); ?>
</section>

<section>
  <?php get_template_part('content/booking/page-booking'); ?>
</section>

<?php
$images = [];
for ($i = 1; $i <= 9; $i++) {
    $img = get_field('leaflet_digital_' . $i);
    if ($img) {
        $images[] = $img;
    }
}
?>

<?php if (!empty($images)): ?>
<section class="relative py-24 overflow-hidden bg-white">
  <!-- Background Decorations -->
  <div class="absolute inset-0 z-0 pointer-events-none">
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-blue-500/5 rounded-full blur-[100px] -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-red-500/5 rounded-full blur-[100px] translate-x-1/2 translate-y-1/2"></div>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-4">
    <div class="text-center mb-16 animate-fade-in">
      <h2 class="text-[#0B1220] text-5xl md:text-7xl font-black tracking-tighter italic uppercase leading-none mb-4" style="font-family: var(--font-hero);">
        LEAFLET <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-blue-700 to-red-600">DIGITAL.</span>
      </h2>
      <p class="text-gray-400 text-sm font-bold uppercase tracking-[0.3em]">Jelajahi Katalog Produk Kami</p>
    </div>

    <div class="swiper leaflet-swiper !overflow-visible">
      <div class="swiper-wrapper">
        <?php foreach ($images as $img): ?>
          <div class="swiper-slide h-auto">
            <div class="group relative rounded-[2rem] overflow-hidden bg-gray-50 border border-gray-100 hover:border-blue-500/30 transition-all duration-700 shadow-xl hover:shadow-blue-500/10 h-full flex flex-col">
              <div class="relative aspect-[3/4] overflow-hidden">
                <img src="<?php echo esc_url($img['url']); ?>" 
                     alt="<?php echo esc_attr($img['alt']); ?>" 
                     class="w-full h-full object-cover group-hover:scale-110 transition-all duration-1000" 
                     loading="lazy">
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <!-- Zoom Button (Functional) -->
                <button type="button" 
                        class="leaflet-zoom-trigger absolute inset-0 w-full h-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-20 cursor-pointer"
                        data-image="<?php echo esc_url($img['url']); ?>"
                        data-title="<?php echo esc_attr($img['title'] ?: 'Katalog Yamaha'); ?>">
                  <div class="h-14 w-14 rounded-full bg-white shadow-2xl flex items-center justify-center text-blue-900 text-xl transform scale-50 group-hover:scale-100 transition-transform duration-500">
                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                  </div>
                </button>
              </div>
              
              <div class="mt-auto bg-white">

                </h3>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      
      <?php if (count($images) > 1): ?>
      <div class="flex justify-center items-center gap-8 mt-12">
        <div class="swiper-pagination !relative !bottom-0 !mt-0 !w-auto"></div>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Lightbox Modal -->
  <div id="leaflet-lightbox" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 md:p-8 bg-[#0B1220]/95 backdrop-blur-md opacity-0 transition-opacity duration-300">
    <button id="close-lightbox" class="absolute top-6 right-6 text-white text-3xl hover:text-red-500 transition-colors z-[10000]">
      <i class="fa-solid fa-xmark"></i>
    </button>
    
    <div class="relative max-w-5xl w-full h-full flex flex-col items-center justify-center">
      <img id="lightbox-img" src="" alt="" class="max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl transform scale-95 transition-transform duration-300">
      <h3 id="lightbox-title" class="text-white text-2xl font-black italic uppercase tracking-tighter mt-6" style="font-family: var(--font-hero);"></h3>
    </div>
  </div>

  <style>
  .leaflet-swiper .swiper-pagination-bullet {
    background: #e5e7eb !important;
    opacity: 1 !important;
    width: 12px !important;
    height: 12px !important;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
    border: 1px solid #f3f4f6 !important;
    margin: 0 4px !important;
  }
  
  .leaflet-swiper .swiper-pagination-bullet-active {
    background: linear-gradient(to right, #2563eb, #dc2626) !important;
    width: 40px !important;
    border-radius: 6px !important;
    border-color: transparent !important;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2) !important;
  }

  #leaflet-lightbox.active {
    display: flex;
    opacity: 1;
  }
  #leaflet-lightbox.active #lightbox-img {
    transform: scale(1);
  }

  @keyframes fade-in {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .animate-fade-in {
    animation: fade-in 1s ease-out forwards;
  }
  </style>

<script>
document.addEventListener("DOMContentLoaded", function() {
  if (typeof Swiper !== 'undefined') {

    const totalImages = <?php echo count($images); ?>;
    
    const swiper = new Swiper(".leaflet-swiper", {
      slidesPerView: 1,   
      spaceBetween: 20,
      loop: true,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
        pauseOnMouseEnter: true
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
        dynamicBullets: false
      },
      breakpoints: {
        640: {
          slidesPerView: <?php echo (count($images) <= 4) ? count($images) : 2; ?>
        },
        768: {
          slidesPerView: <?php echo (count($images) <= 4) ? count($images) : 3; ?>
        },
        1024: {
          slidesPerView: <?php echo (count($images) <= 4) ? count($images) : 4; ?>
        }
      },
      watchOverflow: true,
      on: {
        init: function() {
          updatePaginationVisibility(this);
        },
        breakpoint: function() {
          updatePaginationVisibility(this);
        }
      }
    });
    
    function updatePaginationVisibility(swiperInstance) {
      const paginationEl = swiperInstance.pagination.el;
      if (!paginationEl) return;
      
      const currentSlidesPerView = swiperInstance.params.slidesPerView;
      const slidesCount = totalImages;
      
      const shouldShowPagination = slidesCount > currentSlidesPerView;
      
      if (shouldShowPagination) {
        paginationEl.style.display = 'flex';
        paginationEl.style.marginTop = '20px';
        paginationEl.style.height = 'auto';
      } else {
        paginationEl.style.display = 'none';
        paginationEl.style.marginTop = '0';
        paginationEl.style.height = '0';
      }
    }

    // Lightbox Functionality
    const lightbox = document.getElementById('leaflet-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxTitle = document.getElementById('lightbox-title');
    const closeBtn = document.getElementById('close-lightbox');
    const zoomTriggers = document.querySelectorAll('.leaflet-zoom-trigger');

    zoomTriggers.forEach(trigger => {
      trigger.addEventListener('click', function() {
        const imgSrc = this.getAttribute('data-image');
        const title = this.getAttribute('data-title');
        
        lightboxImg.src = imgSrc;
        lightboxTitle.textContent = title;
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent scroll
      });
    });

    function closeLightbox() {
      lightbox.classList.remove('active');
      document.body.style.overflow = '';
      setTimeout(() => {
        lightboxImg.src = '';
      }, 300);
    }

    closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', function(e) {
      if (e.target === lightbox) closeLightbox();
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && lightbox.classList.contains('active')) {
        closeLightbox();
      }
    });
  }
});
</script>



</section>
<?php endif; ?>

<?php
include 'layouts/footer.php';
?>
