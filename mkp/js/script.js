document.addEventListener('DOMContentLoaded', function() {
    

    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mainMenu = document.querySelector('.main-menu');
    
    if (mobileMenuToggle && mainMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            mainMenu.classList.toggle('active');
            mobileMenuToggle.classList.toggle('active');
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    const style = document.createElement('style');
    style.textContent = `
        .wa-floating-container {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .wa-floating-button {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #ffffff;
            color: #25d366;
            border: 1px solid rgba(0,0,0,0.05);
            cursor: pointer;
            font-size: 24px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .wa-floating-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            color: #128c7e;
        }
        .wa-dropdown {
            position: absolute;
            bottom: 75px;
            right: 0;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            width: 280px;
            display: none;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.5);
            transform-origin: bottom right;
        }
        .wa-dropdown-header {
            padding: 24px 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .wa-dropdown-header .title {
            font-size: 15px;
            font-weight: 700;
            color: #0B1220;
            letter-spacing: -0.01em;
        }
        .wa-dropdown-header .subtitle {
            font-size: 12px;
            color: #64748b;
            font-weight: 400;
        }
        .wa-branch-list {
            padding: 0 12px 12px;
        }
        .wa-branch-item {
            padding: 12px 16px;
            color: #1e293b;
            text-decoration: none !important;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 14px;
        }
        .wa-branch-item:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: translateX(-4px);
        }
        .wa-branch-info {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .wa-branch-name {
            font-size: 13.5px;
            font-weight: 600;
            color: #0B1220;
        }
        .wa-icon-circle {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: rgba(37, 211, 102, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #25d366;
            font-size: 14px;
        }
    `;
    document.head.appendChild(style);

    const waContainer = document.createElement('div');
    waContainer.className = 'wa-floating-container';

    const waButton = document.createElement('button');
    waButton.className = 'wa-floating-button';
    waButton.innerHTML = '<i class="fab fa-whatsapp"></i>';

    const waDropdown = document.createElement('div');
    waDropdown.className = 'wa-dropdown';
    
    waDropdown.innerHTML = `
        <div class="wa-dropdown-header">
            <span class="title">Hubungi Kami</span>
            <span class="subtitle">Pilih lokasi Terdekat</span>
        </div>
        <div class="wa-branch-list"></div>
    `;

    const branchListContainer = waDropdown.querySelector('.wa-branch-list');

    const branches = [
        { name: 'Mekar Bintaro', number: '6281555301191'},
        { name: 'Mekar Bogor', number: '6287716160817'},
        { name: 'Mekar Cibinong', number: '6287816160817'},
        { name: 'Mekar Flagship', number: '6287716160815'}
    ];

    function getWAMessage() {
         const titleEl = document.getElementById('product-title');
         const motorTitle = titleEl ? titleEl.textContent.trim() : '';
         
         if (motorTitle) {
             const selectedColorBtn = document.querySelector('#color-buttons button.bg-gradient-to-r');
             const selectedTypeBtn = document.querySelector('#tipe-buttons button.bg-gradient-to-r');
             
             let motorSelection = '';
             if (selectedColorBtn) {
                 motorSelection = selectedColorBtn.getAttribute('data-color');
             } else if (selectedTypeBtn) {
                 motorSelection = selectedTypeBtn.getAttribute('data-tipe');
             }

             const selectionText = motorSelection ? ` (${motorSelection})` : '';
             return `Halo Team Yamaha Mekar, saya tertarik dengan motor ${motorTitle}${selectionText}. Mohon informasi lebih lanjut.`;
         }
         return 'Halo Team Yamaha Mekar, saya ingin bertanya tentang produk Yamaha.';
     }

    branches.forEach(branch => {
        const item = document.createElement('a');
        item.href = '#';
        item.className = 'wa-branch-item';
        item.innerHTML = `
            <div class="wa-icon-circle">
                <i class="fab fa-whatsapp"></i>
            </div>
            <div class="wa-branch-info">
                <span class="wa-branch-name">${branch.name}</span>
            </div>
        `;

        item.addEventListener('click', (e) => {
            e.preventDefault();
            const message = getWAMessage();
            const url = `https://wa.me/${branch.number}?text=${encodeURIComponent(message)}`;
            window.open(url, '_blank');
        });

        branchListContainer.appendChild(item);
    });

    waContainer.appendChild(waDropdown);
    waContainer.appendChild(waButton);
    document.body.appendChild(waContainer);

    waButton.addEventListener('click', function(e) {
        e.stopPropagation();
        const isVisible = waDropdown.style.display === 'flex';
        waDropdown.style.display = isVisible ? 'none' : 'flex';
        
        if (!isVisible) {
            waDropdown.animate([
                { opacity: 0, transform: 'scale(0.9) translateY(10px)' },
                { opacity: 1, transform: 'scale(1) translateY(0)' }
            ], { duration: 250, easing: 'cubic-bezier(0.175, 0.885, 0.32, 1.275)' });
        }
    });

    document.addEventListener('click', function() {
        waDropdown.style.display = 'none';
    });

    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    

    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));


    function initLazyBg() {
        const lazyBgElements = document.querySelectorAll('.lazy-bg');
        if ('IntersectionObserver' in window) {
            const bgObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        const bg = el.dataset.bg;
                        if (bg) {
                            el.style.backgroundImage = `url('${bg}')`;
                            el.classList.remove('lazy-bg');
                            el.classList.add('bg-loaded');
                        }
                        observer.unobserve(el);
                    }
                });
            }, {
                rootMargin: '50px 0px',
                threshold: 0.01
            });

            lazyBgElements.forEach(el => bgObserver.observe(el));
        } else {
            lazyBgElements.forEach(el => {
                const bg = el.dataset.bg;
                if (bg) {
                    el.style.backgroundImage = `url('${bg}')`;
                    el.classList.add('bg-loaded');
                }
            });
        }
    }

    initLazyBg();
    setTimeout(initLazyBg, 1000);
});