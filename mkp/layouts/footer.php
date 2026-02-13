</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<footer class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-gray-900 text-white mkp-on-dark" style="background: linear-gradient(135deg, #0D1C8C 0%, #071A5A 55%, #0B102A 100%);">
  <div class="absolute inset-0 opacity-15" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.25) 1px, transparent 0); background-size: 18px 18px;"></div>

  <div class="relative">
    <div class="border-b border-white border-opacity-10">
      <div class="max-w-7xl mx-auto px-4 md:px-6 py-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
          <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-white bg-opacity-10 px-4 py-2 text-sm font-semibold text-white text-opacity-90">
              <span class="inline-flex h-2 w-2 rounded-full bg-red-600" style="background-color:#F30B16;"></span>
              Dealer Resmi Yamaha 4S
              <span class="text-white text-opacity-70">•</span>
              Since 2006
            </div>
            <div class="mt-4 text-2xl md:text-3xl font-extrabold tracking-tight mkp-heading">Siap bantu kebutuhan Yamaha kamu.</div>
            <div class="mt-2 text-white text-opacity-80 max-w-2xl">Konsultasi unit, service, sparepart, dan support—dengan standar dealer resmi.</div>
          </div>

          <div class="flex flex-col sm:flex-row gap-3">
            <a href="<?php echo esc_url(home_url('/accessories')); ?>"
               class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 font-semibold text-blue-900 hover:bg-white/90 hover:scale-105 hover:shadow-lg transition-all duration-300 ease-in-out transform" style="color:#0D1C8C;">
              Pilih Accessoriesmu
            </a>
            <a href="<?php echo esc_url(home_url('/motor')); ?>"
               class="inline-flex items-center justify-center rounded-full bg-red-600 px-6 py-3 font-semibold text-white hover:bg-red-700 hover:scale-105 hover:shadow-lg transition-all duration-300 ease-in-out transform" style="background-color:#F30B16;">
              Pilih Motormu
            </a>
          </div>
        </div>
      </div>

    <div class="max-w-7xl mx-auto px-4 md:px-6 pt-12 pb-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-4">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center gap-3">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/mkp.png"
                 alt="Yamaha Mekar Motor"
                 class="h-12 md:h-14 w-auto">
          </a>
          <p class="mt-4 text-sm text-white text-opacity-80 leading-relaxed max-w-md">
            Yamaha Mekar Motor adalah dealer resmi Yamaha kategori 4S (Sales, Service, Sparepart & Support) sejak 30 Agustus 2006.
          </p>

          <div class="mt-5 flex flex-wrap gap-2">
            <span class="inline-flex items-center rounded-full bg-white bg-opacity-10 border border-white border-opacity-10 px-3 py-1 text-xs font-semibold text-white text-opacity-90">Sales</span>
            <span class="inline-flex items-center rounded-full bg-white bg-opacity-10 border border-white border-opacity-10 px-3 py-1 text-xs font-semibold text-white text-opacity-90">Service (ACS)</span>
            <span class="inline-flex items-center rounded-full bg-white bg-opacity-10 border border-white border-opacity-10 px-3 py-1 text-xs font-semibold text-white text-opacity-90">Sparepart Asli</span>
            <span class="inline-flex items-center rounded-full bg-white bg-opacity-10 border border-white border-opacity-10 px-3 py-1 text-xs font-semibold text-white text-opacity-90">Support</span>
          </div>

          <div class="mt-6 flex items-center gap-4">
            <?php
$social = [
  ['url' => 'https://www.instagram.com/yamahamekarmotorofficial/', 'icon' => 'fa-brands fa-instagram'],
  ['url' => 'https://www.facebook.com/YamahaMekarMotor.id/', 'icon' => 'fa-brands fa-facebook'],
  ['url' => 'https://www.tiktok.com/@yamaha_mekarmotor', 'icon' => 'fa-brands fa-tiktok'],
  ['url' => 'https://www.youtube.com/@yamahamekarmotorofficial', 'icon' => 'fa-brands fa-youtube'],
];
            foreach ($social as $s): ?>
              <a href="<?php echo esc_url($s['url']); ?>" target="_blank" rel="noopener noreferrer"
                 class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-white bg-opacity-10 border border-white border-opacity-10 text-white text-opacity-90 hover:bg-opacity-15 hover:text-white transition">
                <i class="fa-brands <?php echo $s['icon']; ?> text-lg"></i>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="lg:col-span-2">
          <h4 class="text-white font-extrabold text-base">Navigasi</h4>
          <ul class="mt-4 space-y-2 text-sm text-white text-opacity-80">
            <li><a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-white transition-colors">Beranda</a></li>
            <li><a href="<?php echo esc_url(home_url('/about')); ?>" class="hover:text-white transition-colors">Tentang Kami</a></li>
            <li><a href="<?php echo esc_url(home_url('/motor')); ?>" class="hover:text-white transition-colors">Motor</a></li>
            <li><a href="<?php echo esc_url(home_url('/accessories')); ?>" class="hover:text-white transition-colors">Accessories</a></li>
            <li><a href="<?php echo esc_url(home_url('/booking')); ?>" class="hover:text-white transition-colors">Booking</a></li>
          </ul>
        </div>

        <div class="lg:col-span-2">
          <h4 class="text-white font-extrabold text-base">Informasi</h4>
          <ul class="mt-4 space-y-2 text-sm text-white text-opacity-80">
            <li><a href="<?php echo esc_url(home_url('/news')); ?>" class="hover:text-white transition-colors">Berita</a></li>
            <li><a href="<?php echo esc_url(home_url('/contact')); ?>" class="hover:text-white transition-colors">Kontak</a></li>
          </ul>
        </div>

        <div class="lg:col-span-4">
          <h4 class="text-white font-extrabold text-base">Lokasi Cabang</h4>
          <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-white text-opacity-80">
            <div class="rounded-2xl bg-white bg-opacity-5 border border-white border-opacity-10 p-4">
              <div class="text-white font-bold">Bogor</div>
              <div class="mt-1">Jl. Pajajaran No.17, RT.01/RW.04, Babakan,Kecamatan Bogor Tengah, Kota Bogor, Jawa Barat. 16128</div>
            </div>
            <div class="rounded-2xl bg-white bg-opacity-5 border border-white border-opacity-10 p-4">
              <div class="text-white font-bold">Cibinong</div>
              <div class="mt-1">Jl. Raya Mayor Oking Jaya Atmaja No.88A, Cirimekar, Kecamatan Cibinong, Kabupaten Bogor, Jawa Barat. 16918</div>
            </div>
            <div class="rounded-2xl bg-white bg-opacity-5 border border-white border-opacity-10 p-4">
              <div class="text-white font-bold">Bintaro</div>
              <div class="mt-1">Jl. RC. Veteran Raya No.162, RT.1/RW.6, Bintaro, Kecamatan Pesanggrahan, Kota Jakarta Selatan, DKI Jakarta. 12330</div>
            </div>
            <div class="rounded-2xl bg-white bg-opacity-5 border border-white border-opacity-10 p-4">
              <div class="text-white font-bold">Jakarta</div>
              <div class="mt-1">Jl. Letjen Suprapto Jl. Cemp. Putih No.402, RT.9/RW.7, Cemp. Putih Tim., Kec. Cemp. Putih, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta. 10510</div>
            </div>
          </div>
        </div>

      </div>

<div class="border-t border-white border-opacity-10 mt-12 pt-6 flex flex-col md:flex-row items-center justify-center gap-3">
  <p class="text-center text-sm text-white text-opacity-70">
    <?php echo date('Y'); ?> Mekar Karya Pratama. All Rights Reserved.
  </p>
</div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>

<script src="https://kit.fontawesome.com/a329084b4e.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/script.js"></script>

</body>
</html>