<?php
get_template_part('layouts/header');
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Satoshi:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@800&display=swap" rel="stylesheet">

<style>
  /* CUSTOM DROPDOWN */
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
    background: radial-gradient(1100px 520px at 18% -10%, rgba(56, 189, 248, .10), transparent 55%),
      radial-gradient(900px 520px at 92% 0%, rgba(230, 0, 18, .08), transparent 52%),
      var(--mk-paper);
    color: var(--mk-text);
    font-family: var(--font-body);
    overflow-x: hidden;
  }

  .mk-shell {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 16px 64px;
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
    position: relative !important;
    margin: 0 auto var(--mk-space-5);
    display: block !important;
    width: 100% !important;
  }

  /* Ensure parent conta !importantiners don't bloc statick!impo tincpositioning */
  #primary.content-area,
  main.site-main,
  .mk-shell {
    overflow: visible !important;
    position: static !important;
  }

  .mk-filter__panel {
    border-radius: var(--mk-r3);
    background: linear-gradient(135deg, rgba(11, 18, 32, .94), rgba(17, 27, 46, .88));
    border: 1px solid rgba(255, 255, 255, .10);
    box-shadow: var(--mk-e2);
    -webkit-backdrop-filter: blur(var(--mk-blur));
    backdrop-filter: blur(var(--mk-blur));
    padding: var(--mk-space-4) var(--mk-space-4);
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
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%23FFFFFF' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.6' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
    background-position: right 14px center;
    background-repeat: no-repeat;
    background-size: 18px;
    padding-right: 44px;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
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

  .mk-chip__icon {
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    background: rgba(255, 255, 255, .06);
    border: 1px solid rgba(255, 255, 255, .10);
    transition: var(--mk-transition-fast);
  }

  .mk-chip__icon img {
    width: 20px;
    height: 20px;
    object-fit: contain;
    transition: var(--mk-transition-fast);
    filter: saturate(1.05);
  }

  .mk-chip.is-active .mk-chip__icon {
    background: rgba(230, 0, 18, .18);
    border-color: rgba(230, 0, 18, .40);
  }

  /* Loading state for chips */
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

  /* RESULTS + GRID */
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

  /* Motor Grid Styles - Updated to match front-page */
  #product-grid {
    display: grid;
    gap: 20px;
    justify-items: stretch;
    align-items: stretch;
    grid-template-columns: repeat(2, 1fr);
  }

  /* Motor Card Styling - Apply same styling as front-page */
  #product-grid .product-card {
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
  #product-grid .product-card::before {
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

  #product-grid .product-card:hover {
    transform: var(--card-transform-hover) !important;
    border-color: var(--card-border-hover) !important;
    box-shadow: var(--card-shadow-hover) !important;
  }

  #product-grid .product-card:hover::before {
    opacity: 1;
  }

  /* Enhanced image container for motor cards */
  #product-grid .product-card .relative.h-48 {
    height: 220px !important;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(0, 51, 160, 0.08), rgba(0, 102, 204, 0.04));
    position: relative;
    flex-shrink: 0;
  }

  /* Image zoom effect for motor cards */
  #product-grid .product-card .relative.h-48 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), filter 0.3s ease;
  }

  #product-grid .product-card:hover .relative.h-48 img {
    transform: scale(1.08);
    filter: brightness(1.05) saturate(1.1);
  }

  /* Motor card content styling */
  #product-grid .product-card .p-5 {
    padding: 20px !important;
    display: flex;
    flex-direction: column;
    flex: 1;
    position: relative;
    z-index: 2;
  }

  /* Motor card title */
  #product-grid .product-card h3 {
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

  #product-grid .product-card:hover h3 {
    color: var(--yamaha-blue) !important;
  }

  /* Motor card varian text */
  #product-grid .product-card p.text-xs.text-gray-600.uppercase.tracking-wide {
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 9px !important;
    color: var(--mk-text-soft) !important;
    letter-spacing: 0.4px !important;
  }

  /* Motor card price section */
  #product-grid .product-card .p-5 > div {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-top: 0;
  }

  #product-grid .product-card .p-5 .flex.items-center.justify-between {
    align-items: center;
    gap: 12px;
  }

  /* Motor card price label */
  #product-grid .product-card p.text-xs.text-gray-600.uppercase {
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 9px !important;
    color: var(--mk-text-soft) !important;
    letter-spacing: 0.4px !important;
  }

  /* Motor card price display */
  #product-grid .product-card p.text-xl.font-bold.text-blue-600 {
    color: var(--yamaha-blue) !important;
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
  }

  /* Motor card "Tanyakan via WhatsApp" text */
  #product-grid .product-card p.text-xs.font-semibold.text-green-600 {
    color: #059669 !important;
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
  }

  /* Desktop grid rules - Better responsive layout */
  @media (min-width: 768px) and (max-width: 1023px) {
    #product-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
  }

  @media (min-width: 1024px) and (max-width: 1279px) {
    #product-grid {
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
    }
  }

  @media (min-width: 1280px) {
    #product-grid {
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
    }
  }

  /* Extra Small Devices (Portrait Phones) */
  @media (max-width: 480px) {
    #product-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
      padding: 0 4px;
    }
    
    #product-grid .product-card {
      min-height: auto !important;
      max-height: none !important;
      display: flex;
      flex-direction: column;
    }
    
    #product-grid .product-card .relative.h-48 {
      height: 180px !important;
      flex-shrink: 0;
    }
    
    /* MAIN FIX - Override a.block.h-full.flex.flex-col */
    #product-grid .product-card > a.block.h-full.flex.flex-col {
      display: flex !important;
      flex-direction: column !important;
      height: auto !important;
      min-height: 0 !important;
    }
    
    /* MAIN FIX - Override p-5 flex flex-col flex-grow */
    #product-grid .product-card .p-5 {
      padding: 8px !important;
      display: flex !important;
      flex-direction: column !important;
      flex-grow: 1 !important;
      min-height: 0 !important;
    }
    
    #product-grid .product-card h3 {
      font-size: 10px !important;
      min-height: auto !important;
      line-height: 1.2 !important;
      margin-bottom: 2px !important;
      flex-shrink: 0;
    }
    
    #product-grid .product-card p.text-xs.text-gray-600.uppercase {
      font-size: 6px !important;
      margin-bottom: 1px !important;
      white-space: nowrap !important;
      flex-shrink: 0;
    }
    
    #product-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 11px !important;
      margin-bottom: 1px !important;
      flex-shrink: 0;
    }
    
    /* Motor card button - SPAN element - HIDE ON MOBILE */
    #product-grid .product-card span.px-4.py-2 {
      display: none !important;
    }
    
    #product-grid .product-card a.ml-4 {
      display: none !important;
    }
    
    /* Tight spacing for mobile */
    #product-grid .product-card .p-5 > div {
      gap: 1px !important;
      display: flex;
      flex-direction: column;
      margin-top: auto !important;
      min-height: 0 !important;
    }
    
    #product-grid .product-card .p-5 .flex.items-center.justify-between {
      align-items: center;
      gap: 4px !important;
      flex-wrap: nowrap !important;
      margin-top: auto !important;
    }
    
    #product-grid .product-card p.text-xs.text-gray-600.uppercase {
      margin-bottom: 0px !important;
      white-space: nowrap !important;
    }
  }

  /* Small Devices (Landscape Phones) */
  @media (min-width: 481px) and (max-width: 767px) {
    #product-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
      padding: 0 8px;
    }
    
    #product-grid .product-card {
      min-height: 280px;
      display: flex;
      flex-direction: column;
    }
    
    #product-grid .product-card .relative.h-48 {
      height: 200px !important;
      flex-shrink: 0;
    }
    
    /* Override a.block.h-full.flex.flex-col - MAIN FIX */
    #product-grid .product-card > a.block.h-full.flex.flex-col {
      display: flex !important;
      flex-direction: column !important;
      height: auto !important;
      min-height: 0 !important;
    }
    
    /* Override p-5 flex flex-col flex-grow - Main Fix */
    #product-grid .product-card .p-5 {
      padding: 12px !important;
      display: flex !important;
      flex-direction: column !important;
      flex-grow: 1 !important;
      min-height: 0 !important;
      height: auto !important;
    }
    
    #product-grid .product-card h3 {
      font-size: 11px !important;
      min-height: 30px !important;
      margin-bottom: 2px !important;
      flex-shrink: 0;
    }
    
    #product-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 13px !important;
      margin-bottom: 2px !important;
      flex-shrink: 0;
    }
    
    #product-grid .product-card a.ml-4 {
      display: none !important;
    }
  }

  /* Medium Tablets调整 */
  @media (min-width: 768px) and (max-width: 1023px) {
    #product-grid .product-card .relative.h-48 {
      height: 220px !important;
    }
    
    #product-grid .product-card .p-5 {
      padding: 16px !important;
    }
    
    #product-grid .product-card h3 {
      font-size: 14px !important;
    }
    
    #product-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 15px !important;
    }
  }

  /* Large Tablets调整 */
  @media (min-width: 1024px) and (max-width: 1279px) {
    #product-grid .product-card .relative.h-48 {
      height: 230px !important;
    }
    
    #product-grid .product-card .p-5 {
      padding: 18px !important;
    }
    
    #product-grid .product-card h3 {
      font-size: 15px !important;
    }
    
    #product-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 16px !important;
    }
  }

  /* Desktop调整 */
  @media (min-width: 1280px) {
    #product-grid .product-card .relative.h-48 {
      height: 240px !important;
    }
    
    #product-grid .product-card .p-5 {
      padding: 20px !important;
    }
    
    #product-grid .product-card h3 {
      font-size: 16px !important;
    }
    
    #product-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 18px !important;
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

  /* PRODUCT CARD (premium: image-first, tighter typography, new elevation) */
  #product-grid .product-card {
    border-radius: var(--mk-r2) !important;
    border: 1px solid var(--card-border-rest) !important;
    background: var(--mk-white) !important;
    box-shadow: var(--card-shadow-rest) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    position: relative;
    overflow: hidden;
  }

  /* Premium gradient overlay for motor cards */
  #product-grid .product-card::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    right: 0;
    height: 2px;
    background: var(--yamaha-gradient);
    z-index: 1;
  }

  #product-grid .product-card:hover {
    transform: var(--card-transform-hover) !important;
    border-color: var(--card-border-hover) !important;
    box-shadow: var(--card-shadow-hover) !important;
  }

  #product-grid .product-card:hover::before {
    opacity: 1;
  }

  /* Enhanced image container for motor cards */
  #product-grid .product-card .relative.h-48 {
    height: 240px !important;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(0, 51, 160, 0.08), rgba(0, 102, 204, 0.04));
  }

  /* Image zoom effect for motor cards */
  #product-grid .product-card .relative.h-48 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), filter 0.3s ease;
  }

  #product-grid .product-card:hover .relative.h-48 img {
    transform: scale(1.08);
    filter: brightness(1.05) saturate(1.1);
  }

  /* Motor card content styling */
  #product-grid .product-card .p-5 {
    padding: 20px !important;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }

  /* Motor card title */
  #product-grid .product-card h3 {
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 16px !important;
    color: var(--mk-text) !important;
    transition: color 0.2s ease;
  }

  #product-grid .product-card:hover h3 {
    color: var(--yamaha-blue) !important;
  }

  /* Motor card varian text */
  #product-grid .product-card p.text-xs.text-gray-600.uppercase.tracking-wide {
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 9px !important;
    color: var(--mk-text-soft) !important;
    letter-spacing: 0.4px !important;
  }

  /* Motor card price section */
  #product-grid .product-card .p-5 > div {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-top: 0;
  }

  #product-grid .product-card .p-5 .flex.items-center.justify-between {
    align-items: center;
    gap: 12px;
  }

  /* Motor card price label */
  #product-grid .product-card p.text-xs.text-gray-600.uppercase {
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
    font-size: 9px !important;
    color: var(--mk-text-soft) !important;
    letter-spacing: 0.4px !important;
  }

  /* Motor card price display */
  #product-grid .product-card p.text-xl.font-bold.text-blue-600 {
    color: var(--yamaha-blue) !important;
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
  }

  /* Motor card "Tanyakan via WhatsApp" text */
  #product-grid .product-card p.text-xs.font-semibold.text-green-600 {
    color: #059669 !important;
    font-family: var(--font-heading) !important;
    font-weight: 600 !important;
  }

  /* Mobile responsive styles for product cards */
  @media (max-width: 767px) {
    #product-grid .product-card h3 {
      font-size: 14px !important;
      line-height: 1.3 !important;
      margin-bottom: 6px !important;
    }

    #product-grid .product-card p.text-xs.text-gray-600.uppercase {
      font-size: 11px !important;
      margin-bottom: 3px !important;
    }

    #product-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 16px !important;
      line-height: 1.2 !important;
    }

    #product-grid .product-card .p-5 > div {
      gap: 8px !important;
    }

    #product-grid .product-card .p-5 {
      padding: 12px 14px 14px !important;
    }
  }

  @media (max-width: 480px) {
    #product-grid .product-card h3 {
      font-size: 13px !important;
      line-height: 1.25 !important;
      margin-bottom: 5px !important;
    }

    #product-grid .product-card p.text-xs.text-gray-600.uppercase {
      font-size: 10px !important;
      margin-bottom: 2px !important;
    }

    #product-grid .product-card p.text-xl.font-bold.text-blue-600 {
      font-size: 14px !important;
      line-height: 1.15 !important;
    }

    #product-grid .product-card .p-5 > div {
      gap: 6px !important;
    }

    #product-grid .product-card .p-5 {
      padding: 10px 12px 12px !important;
    }

    /* Hide results header on mobile */
    .mk-results__head {
      display: none !important;
    }
  }

  /* Active/Focus states for better interaction feedback */
  #product-grid .product-card:active {
    transform: translateY(-2px) scale(1.01) !important;
    box-shadow: var(--card-shadow-active) !important;
    transition: all 0.1s ease !important;
  }

  #product-grid .product-card:focus {
    outline: 2px solid var(--yamaha-blue) !important;
    outline-offset: 2px !important;
  }

  #product-grid .product-card a:focus {
    outline: none !important;
  }

  /* Enhanced hover for touch devices */
  @media (hover: hover) {
    #product-grid .product-card:hover {
      transform: var(--card-transform-hover) !important;
      border-color: var(--card-border-hover) !important;
      box-shadow: var(--card-shadow-hover) !important;
    }
  }

  /* Touch device feedback */
  @media (hover: none) {
    #product-grid .product-card:active {
      transform: scale(0.98) !important;
      box-shadow: var(--card-shadow-rest) !important;
    }
  }
  /* Motor card button */
  #product-grid .product-card span.px-4.py-2.bg-blue-600 {
    background: var(--yamaha-gradient) !important;
    border-radius: 999px !important;
    padding: 10px 18px !important;
    box-shadow: 0 4px 12px rgba(0, 51, 160, 0.3) !important;
    letter-spacing: .2px;
  }

  #product-grid .product-card span.px-4.py-2.bg-blue-600:hover {
    transform: translateY(-2px) scale(1.05) !important;
    box-shadow: 0 8px 20px rgba(0, 51, 160, 0.4) !important;
    filter: brightness(1.1) !important;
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
    .mk-chip__icon { width: 32px; height: 32px; }

    #product-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 14px !important;
    }

    .product-card .p-5 { padding: 14px 14px 16px !important; }
    .product-card p.text-xl.font-bold.text-blue-600 { font-size: 16px !important; }
    .product-card span.px-4.py-2.bg-blue-600 { padding: 8px 12px !important; font-size: 12px !important; }
  }
</style>

<!-- UI REDESIGN: Flagship hero (strong brand lockup + performance aesthetic) -->
<section class="mk-hero">
  <div class="mk-hero__bg">
    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.png'); ?>" alt="">
  </div>
  <div class="mk-hero__overlay"></div>
  <div class="mk-hero__cutlines" aria-hidden="true"></div>

  <div class="mk-shell mk-hero__content">
    <div class="mk-hero__grid">
      <div class="mk-hero__card">
        <div class="mk-hero__brand">
          <span class="mk-hero__brandmark">Yamaha</span>
          <span class="mk-hero__dealer">Mekar Motor</span>
        </div>
        <h1 class="mk-hero__title">Motor Yamaha</h1>
        <p class="mk-hero__subtitle">Koleksi motor dengan karakter performa, desain presisi, dan teknologi terbaru. Pilih jenis motor lalu tentukan subkategori untuk melihat model yang tersedia.</p>
      </div>

      <div class="mk-hero__aside">
        <div class="mk-hero__panel">
          <p class="mk-hero__panelTitle">Dealer Experience</p>
          <div class="mk-hero__panelBody">Tampilan dibuat fokus pada model & harga, dengan filter yang terasa seperti "control deck" — cepat, jelas, dan touch-first.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<div id="primary" class="content-area">
  <main id="main" class="site-main">
    <div class="mk-shell">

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
                  $count = get_posts([
                      'post_type' => 'motor',
                      'posts_per_page' => 1,
                      'fields' => 'ids',
                      'no_found_rows' => true,
                      'update_post_meta_cache' => false,
                      'update_post_term_cache' => false,
                      'tax_query' => [
                          'relation' => 'AND',
                          ['taxonomy' => 'kategori_produk', 'field' => 'slug', 'terms' => [$kat->slug]],
                          ['taxonomy' => 'subkategori_produk', 'field' => 'slug', 'terms' => [$sub->slug]],
                      ]
                  ]);
                  $total = count($count); 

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
          // Use the requested values if they're valid
          $current_kategori = $has_kategori ? $requested_kategori : '';
          $current_subkategori = $has_subkategori ? $requested_subkategori : '';
          
          // If only one is valid, try to set a default for the other
          if ($has_kategori && !$has_subkategori && !empty($valid_subkategori_slugs)) {
              $current_subkategori = $valid_subkategori_slugs[0];
          } elseif (!$has_kategori && $has_subkategori && !empty($valid_kategori_slugs)) {
              $current_kategori = $valid_kategori_slugs[0];
          }
      }

      $can_query = !empty($current_kategori) && !empty($current_subkategori);
      ?>

      <!-- UI REDESIGN: Filter area regrouped into a premium "command deck" (keeps required IDs/classes) -->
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
            <?php render_subkategori_icons($subkategori_terms, $current_kategori, $current_subkategori, $valid_kategori_slugs); ?>
          </div>
        </div>
      </div>

      <!-- UI REDESIGN: Results header + premium grid system (product-grid-container remains the AJAX mount) -->
      <section class="mk-results">
        <div id="product-grid-container">
        <?php if ($can_query): ?>
          <?php
          $args = [
            'post_type' => 'motor',
            'posts_per_page' => -1,
            'tax_query' => [
              'relation' => 'AND',
              // Kategori wajib
              ['taxonomy' => 'kategori_produk', 'field' => 'slug', 'terms' => $current_kategori],
              // Subkategori opsional
              ['taxonomy' => 'subkategori_produk', 'field' => 'slug', 'terms' => $current_subkategori],
            ],
          ];
          $query = new WP_Query($args);

          if ($query->have_posts()): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="product-grid">
              <?php while ($query->have_posts()): $query->the_post(); ?>
                <?php render_motor_product_card(); ?>
              <?php endwhile; ?>
            </div>
          <?php else: ?>
            <div class="text-center py-12">
              <p class="text-gray-600">Tidak ada motor tersedia untuk kombinasi ini.</p>
            </div>
          <?php endif;
          wp_reset_postdata();
          ?>

          <?php 
          if ($current_subkategori) : 
              $subkategori_term = get_term_by('slug', $current_subkategori, 'subkategori_produk');
              if ($subkategori_term) :
                  $image_ids_string = get_term_meta($subkategori_term->term_id, '360_images', true);
                  if (!empty($image_ids_string)) :
                      $image_ids = explode(',', $image_ids_string);
                      if (!empty($image_ids)) : ?>
                          <div class="mkp-360-container mt-12 mb-12">
                              <div class="text-center mb-6">
                                  <h2 class="text-2xl font-bold text-gray-900" style="font-family: var(--font-heading);">
                                      360° View: <?php echo esc_html($subkategori_term->name); ?>
                                  </h2>
                                  <p class="text-gray-600">Drag to rotate the view</p>
                              </div>
                              <div class="mkp-360-viewer-wrapper" style="position: relative; width: 100%; max-width: 800px; margin: 0 auto;">
                                  <div class="mkp-360-viewer loading" id="mkp-360-viewer-subcat" style="position: relative; width: 100%; height: 500px; background: #f8f9fa; border-radius: 20px; overflow: hidden; border: 2px solid #e9ecef; box-shadow: var(--mk-e1); touch-action: none;">
                                      <div class="drag-instruction" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 10; background: rgba(0,0,0,0.5); color: white; padding: 10px 20px; border-radius: 30px; pointer-events: none; opacity: 0; transition: opacity 0.3s;">Drag to rotate</div>
                                      <?php 
                                      $image_count = 0;
                                      foreach ($image_ids as $image_id) {
                                          $image_url = wp_get_attachment_url($image_id);
                                          if ($image_url) {
                                              $is_first = ($image_count === 0) ? 'active' : '';
                                              echo '<img src="' . esc_url($image_url) . '" alt="360 Image ' . ($image_count + 1) . '" class="mkp-360-image ' . $is_first . '" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain; display: ' . ($is_first ? 'block' : 'none') . ';">';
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
                      <?php 
                      endif;
                  endif;
              endif;
          endif; 
          ?>
        <?php else: ?>
          <div class="text-center py-12">
            <p class="text-gray-600">Silakan pilih kategori dan subkategori terlebih dahulu.</p>
          </div>
        <?php endif; ?>
        </div>
      </section>

    </div>
  </main>
</div>

<?php
get_template_part('layouts/footer');

function render_subkategori_icons($terms, $current_kategori, $current_subkategori, $valid_kategori_slugs) {

    foreach ($terms as $term):
        $active = ($current_subkategori === $term->slug);
        $link = add_query_arg([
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
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const subkategoriLinks = document.querySelectorAll('[data-subkategori]');
  const productGridContainer = document.getElementById('product-grid-container');
  const dropdown = document.getElementById('kategori-dropdown');
  const trigger = dropdown ? dropdown.querySelector('.custom-dropdown-trigger') : null;
  const menu = dropdown ? dropdown.querySelector('.custom-dropdown-menu') : null;
  const options = menu ? menu.querySelectorAll('li') : [];

  const params = new URLSearchParams(window.location.search);
  const initKategori = params.get('kategori_produk') || '';
  const initSubkategori = params.get('subkategori_produk') || '';
  
  // Sync with initial state
  if (initKategori && options.length > 0) {
    const activeOption = Array.from(options).find(opt => opt.dataset.value === initKategori);
    if (activeOption && trigger) {
      trigger.querySelector('.custom-dropdown-value').textContent = activeOption.textContent;
      options.forEach(opt => opt.classList.remove('active'));
      activeOption.classList.add('active');
    }
  }

  if (!productGridContainer) return;

  // Function to update active state of sub-kategori chips
  function updateSubkategoriActiveState(activeSubkategori) {
    subkategoriLinks.forEach(link => {
      const linkSubkategori = link.dataset.subkategori;
      if (linkSubkategori === activeSubkategori) {
        link.classList.add('is-active');
      } else {
        link.classList.remove('is-active');
      }
    });
  }

  function updateURL(kategori, subkategori) {
    const url = new URL(window.location);
    kategori ? url.searchParams.set('kategori_produk', kategori) : url.searchParams.delete('kategori_produk');
    subkategori ? url.searchParams.set('subkategori_produk', subkategori) : url.searchParams.delete('subkategori_produk');
    window.history.replaceState({}, '', url);
  }

  function fetchProducts(kategori, subkategori) {
    const formData = new FormData();
    formData.append('action', 'filter_motor_products');
    formData.append('kategori_produk', kategori || '');
    formData.append('subkategori_produk', subkategori || '');
    formData.append('nonce', '<?php echo wp_create_nonce("filter_motor_nonce"); ?>');

    const oldHeight = productGridContainer.offsetHeight;

    productGridContainer.style.minHeight = oldHeight + 'px';
    productGridContainer.innerHTML = `
      <div class="text-center py-8 w-full">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
    `;

    fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        productGridContainer.innerHTML = data.data.html;
        productGridContainer.style.minHeight = '';
        updateURL(kategori, subkategori);
        
        // Re-initialize 360 viewers for new content
        if (typeof initialize360Viewers === 'function') {
            initialize360Viewers();
        }
        
        // Update active state of chips
        updateSubkategoriActiveState(subkategori);
      } else {
        productGridContainer.innerHTML = '<div class="text-center py-8 text-red-600">Gagal memuat.</div>';
        productGridContainer.style.minHeight = '';
      }
    })
    .catch(() => {
      productGridContainer.innerHTML = '<div class="text-center py-8 text-red-600">Koneksi gagal.</div>';
      productGridContainer.style.minHeight = '';
    });
  }

  // Custom dropdown functionality
  if (trigger && menu) {
    // Toggle menu
    trigger.addEventListener('click', function(e) {
      e.stopPropagation();
      const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
      trigger.setAttribute('aria-expanded', !isExpanded);
      menu.hidden = isExpanded;
    });

    // Close when clicking outside
    document.addEventListener('click', function(e) {
      if (!dropdown.contains(e.target)) {
        trigger.setAttribute('aria-expanded', 'false');
        menu.hidden = true;
      }
    });

    // Handle option click
    options.forEach(option => {
      option.addEventListener('click', function(e) {
        e.preventDefault();
        const value = this.dataset.value;
        const url = this.dataset.url;

        // Update trigger text
        trigger.querySelector('.custom-dropdown-value').textContent = this.textContent;

        // Remove active class from all
        options.forEach(opt => opt.classList.remove('active'));
        this.classList.add('active');

        // Close menu
        trigger.setAttribute('aria-expanded', 'false');
        menu.hidden = true;

        // Trigger product reload
        const currentSubkategori = new URLSearchParams(window.location.search).get('subkategori_produk') || '';
        fetchProducts(value, currentSubkategori);

        // Update URL
        updateURL(value, currentSubkategori);
      });
    });

    // Keyboard navigation
    trigger.addEventListener('keydown', function(e) {
      if (e.key === 'ArrowDown' || e.key === 'Enter') {
        e.preventDefault();
        trigger.click();
      }
    });
  }
  
  subkategoriLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      
      // Get current kategori from dropdown
      const activeOption = Array.from(options).find(opt => opt.classList.contains('active'));
      const activeKategori = activeOption ? activeOption.dataset.value : '';
      const clickedSubkategori = link.dataset.subkategori || new URL(link.href).searchParams.get('subkategori_produk') || '';
      
      // If clicking the already active chip, don't do anything
      if (link.classList.contains('is-active')) {
        return;
      }
      
      fetchProducts(activeKategori, clickedSubkategori);
    });
  });

  // Initialize active state on page load
  updateSubkategoriActiveState(initSubkategori);
  
  // Auto-load products if both kategori and subkategori are in URL
  if (initKategori && initSubkategori && productGridContainer) {
    fetchProducts(initKategori, initSubkategori);
  }
});
</script>