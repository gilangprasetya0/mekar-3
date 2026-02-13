<style>
  :root {
    --mk-navy-dark: #001F3F;
    --mk-navy: #003366;
    --mk-navy-light: #00509D;
    --font-primary: "Helvetica Neue", Helvetica, Arial, sans-serif;
  }
  .font-primary { font-family: var(--font-primary); }
</style>

<section class="relative min-h-screen flex items-start justify-center overflow-hidden font-primary bg-[#001F3F]">
  <div class="absolute inset-0 z-0">

     <div 
        class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-transform duration-1000 scale-105 opacity-30"
        style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/bengkel.png');"
     ></div>
 
     <div class="absolute inset-0 bg-gradient-to-br from-[#001F3F]/95 via-[#001F3F]/80 to-[#001F3F]/95"></div>
    <div class="absolute inset-0 opacity-10 mix-blend-overlay" 
         style="background-image: repeating-linear-gradient(90deg, rgba(255,255,255,0.05) 0, rgba(255,255,255,0.05) 1px, transparent 1px, transparent 24px);"></div>
    
    <div class="absolute top-[-10%] left-[-10%] w-[600px] h-[600px] bg-[#003366]/30 rounded-full blur-[120px] animate-pulse"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-[#00509D]/20 rounded-full blur-[120px] animate-pulse" style="animation-delay: 2s;"></div>
  </div>

  <div class="relative z-10 w-full max-w-6xl mx-auto px-4 pt-28 md:pt-24 lg:pt-28 pb-20">
    <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
      
      <div class="space-y-10 animate-fade-in">
        <div class="flex items-center space-x-5">
          <div 
            class="w-20 h-20 rounded-2xl bg-white/[0.08] backdrop-blur-md flex items-center justify-center border border-white/10 shadow-2xl overflow-hidden group hover:border-white/20 transition-all duration-500"
            style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/yamaha.png'); background-size: 70%; background-position: center; background-repeat: no-repeat;"
            aria-label="Logo Yamaha"
          ></div>
          <div>
            <h2 class="text-white text-3xl font-bold uppercase tracking-tighter leading-none">
                YAMAHA <span class="text-[#00509D]">MEKAR</span>
            </h2>
            <p class="text-white/50 text-[10px] uppercase tracking-[0.3em] font-bold mt-2">Official Service Center</p>
          </div>
        </div>

        <div class="space-y-6">
          <h1 class="text-6xl lg:text-7xl font-bold leading-[0.85] uppercase tracking-tighter italic">
            <span class="text-white">BOOKING</span>
            <br />
            <span class="text-[#00509D]">SERVICE</span>
          </h1>
          <p class="text-lg text-white/70 leading-relaxed max-w-lg font-normal">
            Jadwalkan perawatan motor Yamaha Anda dengan sistem booking online praktis. 
            <span class="text-white">Pilih cabang, tentukan waktu,</span> dan dapatkan konfirmasi via WhatsApp.
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="group flex items-center space-x-4 bg-white/[0.04] hover:bg-white/[0.06] backdrop-blur-md rounded-[20px] p-5 border border-white/10 hover:border-white/20 transition-all duration-500">
            <div class="w-12 h-12 bg-[#003366]/20 rounded-xl flex items-center justify-center border border-[#00509D]/20 group-hover:scale-110 transition-transform duration-500">
              <svg class="w-6 h-6 text-[#00509D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-white text-sm uppercase tracking-wider">Proses Cepat</h3>
              <p class="text-[10px] text-white/40 uppercase font-bold tracking-widest mt-1">Boking Tanpa Ribet</p>
            </div>
          </div>
          <div class="group flex items-center space-x-4 bg-white/[0.04] hover:bg-white/[0.06] backdrop-blur-md rounded-[20px] p-5 border border-white/10 hover:border-white/20 transition-all duration-500">
            <div class="w-12 h-12 bg-[#00509D]/20 rounded-xl flex items-center justify-center border border-[#00509D]/20 group-hover:scale-110 transition-transform duration-500">
              <svg class="w-6 h-6 text-[#00509D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-white text-sm uppercase tracking-wider">4 Cabang</h3>
              <p class="text-[10px] text-white/40 uppercase font-bold tracking-widest mt-1">Tersebar di Jabodetabek</p>
            </div>
          </div>
        </div>
      </div>

      <div class="animate-slide-up">
        <div class="bg-white/[0.06] backdrop-blur-[24px] border border-white/[0.12] rounded-[32px] p-8 lg:p-10 shadow-2xl relative overflow-hidden group/card">

          <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-[#003366] via-[#00509D] to-[#003366] opacity-50"></div>
          
          <div class="text-center mb-10 relative z-10">
            <h3 class="text-3xl font-bold text-white mb-2 uppercase tracking-tighter italic">Form Booking</h3>
            <!-- <div class="w-12 h-1 bg-[#00509D] mx-auto rounded-full mb-4"></div> -->
            <p class="text-white/50 text-[10px] font-bold uppercase tracking-[0.3em]">Isi data untuk jadwalkan service</p>
          </div>

          <div class="mb-8 relative z-10">
            <label for="cabang" class="block text-[10px] font-bold text-white/80 uppercase tracking-[0.2em] mb-3 ml-1">
              Pilih Cabang
            </label>
            <div class="relative group/input">
              <select id="cabang" name="cabang" required class="w-full px-5 py-4 rounded-2xl border border-white/10 focus:border-[#00509D] focus:ring-2 focus:ring-[#00509D]/20 bg-white/[0.05] text-white placeholder-white/30 font-bold outline-none transition-all duration-300 appearance-none cursor-pointer hover:bg-white/[0.08] text-sm uppercase tracking-wider">
                <option value="" class="bg-[#001F3F] text-white">-- Pilih Cabang --</option>
                <option value="Bogor" class="bg-[#001F3F] text-white">Mekar Motor Bogor</option>
                <option value="Cibinong" class="bg-[#001F3F] text-white">Mekar Motor Cibinong</option>
                <option value="Bintaro" class="bg-[#001F3F] text-white">Mekar Motor Bintaro</option>
                <option value="flagship" class="bg-[#001F3F] text-white">Mekar Flagship Shop</option>
              </select>
              <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-white/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path>
                </svg>
              </div>
            </div>
          </div>

          <form id="bookingForm" class="space-y-6 opacity-0 pointer-events-none transition-all duration-700 transform translate-y-8 relative z-10">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div class="space-y-2">
                <label for="nama" class="block text-[10px] font-bold text-white/80 uppercase tracking-[0.2em] ml-1">Nama Lengkap</label>
                <div class="relative group/input">
                  <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-white/20 group-focus-within/input:text-[#00509D] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                  </div>
                  <input type="text" id="nama" name="nama" required class="w-full pl-12 pr-4 py-4 rounded-2xl border border-white/10 focus:border-[#00509D] focus:ring-2 focus:ring-[#00509D]/20 bg-white/[0.05] text-white placeholder-white/10 font-bold outline-none transition-all duration-300 hover:bg-white/[0.08] text-sm uppercase tracking-wider" placeholder="INPUT NAMA">
                </div>
              </div>

              <div class="space-y-2">
                <label for="motor" class="block text-[10px] font-bold text-white/80 uppercase tracking-[0.2em] ml-1">Tipe Motor</label>
                <div class="relative group/input">
                  <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-white/20 group-focus-within/input:text-[#00509D] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                  </div>
                  <input type="text" id="motor" name="motor" required class="w-full pl-12 pr-4 py-4 rounded-2xl border border-white/10 focus:border-[#00509D] focus:ring-2 focus:ring-[#00509D]/20 bg-white/[0.05] text-white placeholder-white/10 font-bold outline-none transition-all duration-300 hover:bg-white/[0.08] text-sm uppercase tracking-wider" placeholder="CONTOH: NMAX">
                </div>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-5">
              <div class="space-y-2">
                <label for="tanggal" class="block text-[10px] font-bold text-white/80 uppercase tracking-[0.2em] ml-1">Tanggal Service</label>
                <div class="relative group/input">
                  <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-20">
                    <svg class="w-5 h-5 text-white/20 group-focus-within/input:text-[#00509D] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                  <input type="date" id="tanggal" name="tanggal" required class="w-full pl-12 pr-4 py-4 rounded-2xl border border-white/10 focus:border-[#00509D] focus:ring-2 focus:ring-[#00509D]/20 bg-white/[0.05] text-white font-bold outline-none transition-all duration-300 hover:bg-white/[0.08] [color-scheme:dark] relative z-10 text-sm">
                </div>
              </div>
              <div class="space-y-2">
                <label for="jam" class="block text-[10px] font-bold text-white/80 uppercase tracking-[0.2em] ml-1">Jam Service</label>
                <div class="relative group/input">
                  <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-20">
                    <svg class="w-5 h-5 text-white/20 group-focus-within/input:text-[#00509D] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                  <input type="time" id="jam" name="jam" required class="w-full pl-12 pr-4 py-4 rounded-2xl border border-white/10 focus:border-[#00509D] focus:ring-2 focus:ring-[#00509D]/20 bg-white/[0.05] text-white font-bold outline-none transition-all duration-300 hover:bg-white/[0.08] [color-scheme:dark] relative z-10 text-sm" min="08:00" max="16:00">
                </div>
              </div>
            </div>

            <button type="submit" class="w-full py-5 px-6 text-white font-bold rounded-2xl shadow-xl hover:shadow-[#003366]/20 hover:-translate-y-1 transition-all duration-500 flex items-center justify-center space-x-3 group uppercase tracking-[0.15em] bg-[#003366] hover:bg-[#00509D] italic">
              <svg class="w-6 h-6 group-hover:rotate-12 transition-transform duration-500" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.414 0 .018 5.396.015 12.03a11.811 11.811 0 001.592 5.96L0 24l6.12-1.605a11.779 11.779 0 005.926 1.594h.005c6.637 0 12.032-5.396 12.035-12.032a11.762 11.762 0 00-3.414-8.482"/>
              </svg>
              <span>Daftar Sekarang</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  @keyframes fade-in {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }
  
  @keyframes slide-up {
    from { opacity: 0; transform: translateY(60px); }
    to { opacity: 1; transform: translateY(0); }
  }
  
  .animate-fade-in {
    animation: fade-in 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
  }
  
  .animate-slide-up {
    animation: slide-up 1.2s cubic-bezier(0.2, 0.8, 0.2, 1) 0.2s both;
  }
  
  /* Menghilangkan icon picker bawaan browser di sebelah kanan */
  input[type="date"]::-webkit-calendar-picker-indicator,
  input[type="time"]::-webkit-calendar-picker-indicator {
    background: transparent;
    bottom: 0;
    color: transparent;
    cursor: pointer;
    height: auto;
    left: 0;
    position: absolute;
    right: 0;
    top: 0;
    width: auto;
    z-index: 30;
  }

  /* Custom Scrollbar for Select */
   select option {
     background: #001F3F;
     color: white;
     padding: 12px;
   }
 </style>

<script>
  document.getElementById('tanggal').min = new Date().toISOString().split('T')[0];

  const cabangSelect = document.getElementById('cabang');
  const bookingForm = document.getElementById('bookingForm');

  cabangSelect.addEventListener('change', function() {
    if (this.value) {
      bookingForm.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-8');
      bookingForm.classList.add('opacity-100', 'translate-y-0');
    } else {
      bookingForm.classList.add('opacity-0', 'pointer-events-none', 'translate-y-8');
      bookingForm.classList.remove('opacity-100', 'translate-y-0');
    }
  });

  bookingForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const btn = this.querySelector('button[type="submit"]');
    const originalContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `
      <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      <span>Menghubungkan...</span>
    `;

    const formData = new FormData(this);
    const nama = formData.get('nama');
    const motor = formData.get('motor');
    const tanggal = formData.get('tanggal');
    const jam = formData.get('jam');
    const cabang = cabangSelect.value;

    const dateObj = new Date(tanggal);
    const formattedDate = dateObj.toLocaleDateString('id-ID', {
      weekday: 'long',
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });

    const pesan = ` *BOOKING SERVICE YAMAHA MEKAR* 

Halo Team Yamaha Mekar ${cabang}!

Saya ingin melakukan booking service dengan detail berikut:
• Nama: ${nama}
• Tipe Motor: ${motor}
• Tanggal: ${formattedDate}
• Jam: ${jam}

Mohon konfirmasi ketersediaan slot service. Terima kasih! :)`;

    const nomorWa = {
      "Bogor": "6287773791919",
      "Bintaro": "6282121999772",
      "Cibinong": "6281818122225",
      "flagship": "6287716160815",
    };
    const nomor = nomorWa[cabang];

    setTimeout(() => {
      window.open(`https://wa.me/${nomor}?text=${encodeURIComponent(pesan)}`, '_blank');
      
      this.reset();
      cabangSelect.value = '';
      bookingForm.classList.add('opacity-0', 'pointer-events-none', 'translate-y-8');
      bookingForm.classList.remove('opacity-100', 'translate-y-0');
      btn.innerHTML = originalContent;
      btn.disabled = false;
    }, 800);
  });
</script>