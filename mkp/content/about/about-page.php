<div class="mx-auto w-full bg-white overflow-x-hidden font-sans">

    <section class="relative min-h-[85vh] flex items-center pt-20 overflow-hidden">

        <div class="absolute inset-0 bg-slate-50">

            <div class="absolute top-[-10%] left-[-10%] w-[60%] h-[60%] rounded-full bg-blue-600/10 blur-[120px] animate-pulse"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[60%] h-[60%] rounded-full bg-red-600/10 blur-[120px] animate-pulse" style="animation-delay: 2s"></div>
            

            <div class="absolute inset-0 opacity-[0.05]" style="background-image: radial-gradient(#003580 0.5px, transparent 0.5px); background-size: 24px 24px;"></div>
            <div class="absolute inset-0 opacity-[0.02]" style="background-image: url('data:image/svg+xml,%3Csvg width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cpath d=\"M0 0h20L0 20z\" fill=\"%23000\" fill-opacity=\"1\"/%3E%3C/svg%3E');"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">
                <div class="lg:col-span-7">

                    <h1 class="text-slate-900 text-6xl sm:text-7xl md:text-8xl font-black leading-[0.85] tracking-tighter mb-8 italic">
                        Yamaha<br/>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-800 via-blue-900 to-red-600">Mekar Motor.</span>
                    </h1>
                    
                    <p class="text-slate-600 text-xl md:text-2xl leading-relaxed max-w-2xl mb-12 font-medium">
                        dealer resmi Yamaha kategori 4S<span class="text-blue-900 font-bold border-b-2 border-blue-900/20"> (Sales, Service, Sparepart & Support) </span> dengan komitmen pada kualitas layanan, tanggung jawab, serta kontribusi positif bagi pelanggan dan komunitas.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-5 mb-16">
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="group relative inline-flex items-center justify-center overflow-hidden rounded-2xl bg-blue-900 px-10 py-5 font-black text-white transition-all duration-300 shadow-2xl shadow-blue-900/30 hover:shadow-blue-900/50">
                            <div class="absolute inset-0 w-0 bg-red-600 transition-all duration-300 group-hover:w-full"></div>
                            <span class="relative flex items-center">
                                Hubungi Kami
                                <i class="fa-solid fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </a>
                        <a href="<?php echo esc_url(home_url('/booking')); ?>" class="group inline-flex items-center justify-center rounded-2xl bg-white border-2 border-slate-200 px-10 py-5 font-black text-slate-900 hover:border-blue-900 hover:text-blue-900 transition-all duration-300 shadow-lg shadow-slate-200/50">
                            Booking Service
                            <i class="fa-solid fa-calendar-check ml-3 opacity-30 group-hover:opacity-100 transition-opacity"></i>
                        </a>
                    </div>

                    <div class="flex flex-wrap gap-8 md:gap-14 items-center py-10 border-t border-slate-200">
                        <div class="group">
                            <div class="text-slate-400 text-[11px] uppercase tracking-[0.4em] font-black mb-2">Experience</div>
                            <div class="text-blue-900 text-4xl font-black group-hover:text-red-600 transition-colors tracking-tighter"><?php echo date('Y') - 2006; ?>+ <span class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em] ml-1">Years</span></div>
                        </div>
                        <div class="w-px h-12 bg-slate-200 hidden md:block"></div>
                        <div class="group">
                            <div class="text-slate-400 text-[11px] uppercase tracking-[0.4em] font-black mb-2">Certified</div>
                            <div class="text-blue-900 text-4xl font-black group-hover:text-red-600 transition-colors tracking-tighter">ACS <span class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em] ml-1">Shop</span></div>
                        </div>
                        <div class="w-px h-12 bg-slate-200 hidden md:block"></div>
                        <div class="flex flex-col gap-2">
                            <a href="<?php echo esc_url(home_url('/motor')); ?>" class="group flex items-center gap-3 px-6 py-2.5 rounded-xl bg-blue-900 text-white hover:bg-red-600 transition-all duration-300 shadow-xl shadow-blue-900/20">
                                <i class="fa-solid fa-motorcycle text-sm"></i>
                                <span class="text-xs font-black uppercase tracking-[0.15em]">Motor</span>
                            </a>
                            <a href="<?php echo esc_url(home_url('/accessories')); ?>" class="group flex items-center gap-3 px-6 py-2.5 rounded-xl bg-white border-2 border-slate-100 text-slate-900 hover:border-blue-900 hover:text-blue-900 transition-all duration-300">
                                <i class="fa-solid fa-helmet-safety text-sm text-slate-300 group-hover:text-blue-900 transition-colors"></i>
                                <span class="text-xs font-black uppercase tracking-[0.15em]">Accessories</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 relative">
                    <div class="relative group">

                        <div class="absolute -top-12 -right-12 w-48 h-48 bg-blue-600/10 rounded-full blur-3xl animate-pulse"></div>
                        <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-red-600/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s"></div>
                        
                        <div class="relative rounded-[4rem] overflow-hidden border-[16px] border-white shadow-[0_48px_80px_-16px_rgba(0,0,0,0.15)] bg-slate-100 group-hover:scale-[1.02] transition-transform duration-700">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/banner-potrait.png"
                                 class="w-full h-[550px] md:h-[700px] object-cover scale-108 group-hover:scale-110 transition-transform duration-1000" />
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-blue-950/60 via-transparent to-transparent"></div>

                            <div class="absolute bottom-8 right-8">
                                <div class="px-6 py-4 rounded-3xl bg-white/10 backdrop-blur-xl border border-white/20 shadow-2xl inline-flex items-center justify-center">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/mkp_header.png" class="h-10 w-auto filter brightness-0 invert opacity-80" />
                                </div>
                            </div>
                        </div>

                        <div class="absolute -bottom-6 -right-6 w-24 h-24 border-b-4 border-r-4 border-red-600 rounded-br-[3rem] opacity-50"></div>
                        <div class="absolute -top-6 -left-6 w-24 h-24 border-t-4 border-l-4 border-blue-900 rounded-tl-[3rem] opacity-50"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="py-24 md:py-40 bg-slate-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center max-w-3xl mx-auto mb-32">
                <div class="inline-flex items-center gap-4 mb-6">
                    <span class="h-px w-8 bg-red-600"></span>
                    <span class="text-red-600 font-black text-xs uppercase tracking-[0.4em]">Kenapa Memilih Kami?</span>
                    <span class="h-px w-8 bg-red-600"></span>
                </div>
                <h3 class="text-slate-900 text-5xl md:text-7xl font-black tracking-tighter mb-8 italic">Setiap Aspek<br/><span class="text-blue-900">layanan kami.</span></h3>
                <p class="text-slate-500 text-xl font-medium">dirancang untuk melampaui ekspektasi, menggabungkan keahlian teknis dengan kenyamanan maksimal bagi setiap pengendara Yamaha.</p>
            </div>

            <div class="relative">

                <div class="absolute left-1/2 -translate-x-1/2 top-0 bottom-0 w-2 bg-slate-100 hidden md:block rounded-full overflow-hidden">
                    <div class="absolute top-0 bottom-0 left-0 w-full bg-gradient-to-b from-blue-900 via-red-600 to-blue-900 opacity-20"></div>
                </div>

                <div class="space-y-32 md:space-y-48">

                    <div class="relative group">
                        <div class="md:flex items-center gap-16 lg:gap-24">
                            <div class="md:w-1/2 md:text-right mb-10 md:mb-0">
                            <div class="text-slate-900 text-3xl lg:text-4xl font-black mb-6 italic">Layanan Untuk Anda.</div>    
                            
                                <p class="text-slate-500 text-lg lg:text-xl leading-relaxed font-medium">Setiap aspek dirancang melampaui ekspektasi, menggabungkan keaslian produk dengan kenyamanan maksimal bagi pengendara Yamaha.</p>
                            </div>
                            <div class="absolute left-1/2 -translate-x-1/2 top-0 hidden md:flex items-center justify-center w-16 h-16 rounded-3xl bg-white border-4 border-blue-900 z-10 shadow-2xl group-hover:scale-125 group-hover:rotate-12 transition-all duration-500">
                                <i class="fa-solid fa-flag-checkered text-blue-900 text-2xl"></i>
                            </div>
                            <div class="md:w-1/2">
                                <div class="relative rounded-[3rem] overflow-hidden shadow-2xl group-hover:scale-[1.02] transition-all duration-700 bg-slate-100 aspect-video flex items-center justify-center border-8 border-white">
                                    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/5 to-transparent"></div>
                                    <i class="fa-solid fa-store text-8xl text-slate-200 group-hover:text-blue-900/10 transition-colors"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative group">
                        <div class="md:flex flex-row-reverse items-center gap-16 lg:gap-24">
                            <div class="md:w-1/2 mb-10 md:mb-0">
                                <h4 class="text-slate-900 text-3xl lg:text-4xl font-black mb-6 italic">Painting Custom.</h4>
                                <p class="text-slate-500 text-lg lg:text-xl leading-relaxed font-medium">Satu-satunya Dealer Resmi dengan layanan pengecatan eksklusif berstandar pabrik Yamaha, tetap terjamin garansi.</p>
                            </div>
                            <div class="absolute left-1/2 -translate-x-1/2 top-0 hidden md:flex items-center justify-center w-16 h-16 rounded-3xl bg-white border-4 border-red-600 z-10 shadow-2xl group-hover:scale-125 group-hover:-rotate-12 transition-all duration-500">
                                <i class="fa-solid fa-up-right-from-square text-red-600 text-2xl"></i>
                            </div>
                            <div class="md:w-1/2">
                                <div class="relative rounded-[3rem] overflow-hidden shadow-2xl group-hover:scale-[1.02] transition-all duration-700 bg-slate-100 aspect-video flex items-center justify-center border-8 border-white">
                                    <div class="absolute inset-0 bg-gradient-to-br from-red-600/5 to-transparent"></div>
                                    <i class="fa-solid fa-building-circle-check text-8xl text-slate-200 group-hover:text-red-600/10 transition-colors"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative group">
                        <div class="md:flex items-center gap-16 lg:gap-24">
                            <div class="md:w-1/2 md:text-right mb-10 md:mb-0">
                                <h4 class="text-slate-900 text-3xl lg:text-4xl font-black mb-6 italic">Apparel & Gear.</h4>
                                <p class="text-slate-500 text-lg lg:text-xl leading-relaxed font-medium">Apparel dan aksesoris original Yamaha, dirancang untuk melengkapi gaya berkendara Anda</p>
                            </div>
                            <div class="absolute left-1/2 -translate-x-1/2 top-0 hidden md:flex items-center justify-center w-16 h-16 rounded-3xl bg-white border-4 border-blue-900 z-10 shadow-2xl group-hover:scale-125 group-hover:rotate-12 transition-all duration-500">
                                <i class="fa-solid fa-certificate text-blue-900 text-2xl"></i>
                            </div>
                            <div class="md:w-1/2">
                                <div class="relative rounded-[3rem] overflow-hidden shadow-2xl group-hover:scale-[1.02] transition-all duration-700 bg-slate-100 aspect-video flex items-center justify-center border-8 border-white">
                                    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/5 to-transparent"></div>
                                    <i class="fa-solid fa-award text-8xl text-slate-200 group-hover:text-blue-900/10 transition-colors"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative group">
                        <div class="md:flex flex-row-reverse items-center gap-16 lg:gap-24">
                            <div class="md:w-1/2 mb-10 md:mb-0">
                                <h4 class="text-slate-900 text-3xl lg:text-4xl font-black mb-6 italic">Dukungan Penjualan Terbaik.</h4>
                                <p class="text-slate-500 text-lg lg:text-xl leading-relaxed font-medium">Penjualan sepeda motor secara cash maupun kredit, mencakup produk reguler hingga modifikasi painting custom, dengan jangkauan luas di Jakarta, Bogor, Depok, Tangerang, dan Bekasi.</p>
                            </div>
                            <div class="absolute left-1/2 -translate-x-1/2 top-0 hidden md:flex items-center justify-center w-16 h-16 rounded-3xl bg-white border-4 border-red-600 z-10 shadow-2xl group-hover:scale-125 group-hover:-rotate-12 transition-all duration-500">
                                <i class="fa-solid fa-rocket text-red-600 text-2xl"></i>
                            </div>
                            <div class="md:w-1/2">
                                <div class="relative rounded-[3rem] overflow-hidden shadow-2xl group-hover:scale-[1.02] transition-all duration-700 bg-slate-100 aspect-video flex items-center justify-center border-8 border-white">
                                    <div class="absolute inset-0 bg-gradient-to-br from-red-600/5 to-transparent"></div>
                                    <i class="fa-solid fa-mobile-screen-button text-8xl text-slate-200 group-hover:text-red-600/10 transition-colors"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


 

    <section class="py-24 md:py-40 bg-slate-900 relative overflow-hidden">

        <div class="absolute inset-0 overflow-hidden opacity-30">
            <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_20%_20%,#003580,transparent)]"></div>
            <div class="absolute bottom-0 right-0 w-full h-full bg-[radial-gradient(circle_at_80%_80%,#D01F26,transparent)]"></div>

            <div class="absolute inset-0 opacity-[0.05]" style="background-image: url('data:image/svg+xml,%3Csvg width=\"40\" height=\"40\" viewBox=\"0 0 40 40\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cpath d=\"M0 0h20v20H0V0zm20 20h20v20H20V20z\" fill=\"%23fff\" fill-opacity=\"1\" fill-rule=\"evenodd\"/%3E%3C/svg%3E');"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-end justify-between gap-12 mb-24">
                <div class="max-w-2xl">
                    <h3 class="text-white text-5xl md:text-7xl font-black tracking-tighter leading-none italic">
                        INTEGRATED <br/>
                        <span class="text-blue-500 underline decoration-red-600 decoration-8 underline-offset-8">4S SYSTEM.</span>
                    </h3>
                </div>
                <p class="text-slate-400 text-xl max-w-md pb-2 font-medium border-l-2 border-slate-800 pl-8">
                    Ekosistem layanan terpadu yang dirancang untuk menjaga performa sepeda motor Yamaha Anda tetap optimal.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-32">

                <div class="group relative p-10 rounded-[3rem] bg-white/5 border border-white/10 hover:bg-white transition-all duration-700 overflow-hidden cursor-default">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-blue-600/20 rounded-full blur-[80px] -mr-20 -mt-20 group-hover:bg-blue-600/40 transition-all"></div>
                    <div class="relative z-10">
                        <div class="h-20 w-20 rounded-[2rem] bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center mb-10 shadow-2xl shadow-blue-600/30 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                            <i class="fa-solid fa-handshake text-white text-3xl"></i>
                        </div>
                        <h4 class="text-white group-hover:text-slate-900 text-3xl font-black mb-4 transition-colors">Sales</h4>
                        <p class="text-slate-400 group-hover:text-slate-600 leading-relaxed font-medium transition-colors">Layanan penjualan resmi Yamaha dengan pilihan pembayaran tunai maupun kredit.</p>
                    </div>
                </div>

                <div class="group relative p-10 rounded-[3rem] bg-white/5 border border-white/10 hover:bg-white transition-all duration-700 overflow-hidden cursor-default">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-red-600/20 rounded-full blur-[80px] -mr-20 -mt-20 group-hover:bg-red-600/40 transition-all"></div>
                    <div class="relative z-10">
                        <div class="h-20 w-20 rounded-[2rem] bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center mb-10 shadow-2xl shadow-red-600/30 group-hover:scale-110 group-hover:-rotate-6 transition-all duration-500">
                            <i class="fa-solid fa-screwdriver-wrench text-white text-3xl"></i>
                        </div>
                        <h4 class="text-white group-hover:text-slate-900 text-3xl font-black mb-4 transition-colors">Service</h4>
                        <p class="text-slate-400 group-hover:text-slate-600 leading-relaxed font-medium transition-colors">Layanan servis berkala dengan prosedur resmi Yamaha dan teknisi terlatih.</p>
                    </div>
                </div>

                <div class="group relative p-10 rounded-[3rem] bg-white/5 border border-white/10 hover:bg-white transition-all duration-700 overflow-hidden cursor-default">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-blue-600/20 rounded-full blur-[80px] -mr-20 -mt-20 group-hover:bg-blue-600/40 transition-all"></div>
                    <div class="relative z-10">
                        <div class="h-20 w-20 rounded-[2rem] bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center mb-10 shadow-2xl shadow-blue-600/30 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                            <i class="fa-solid fa-gears text-white text-3xl"></i>
                        </div>
                        <h4 class="text-white group-hover:text-slate-900 text-3xl font-black mb-4 transition-colors">Sparepart</h4>
                        <p class="text-slate-400 group-hover:text-slate-600 leading-relaxed font-medium transition-colors">Jaminan 100% keaslian Yamaha Genuine Parts (YGP) untuk daya tahan maksimal.</p>
                    </div>
                </div>

                <div class="group relative p-10 rounded-[3rem] bg-white/5 border border-white/10 hover:bg-white transition-all duration-700 overflow-hidden cursor-default">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-red-600/20 rounded-full blur-[80px] -mr-20 -mt-20 group-hover:bg-red-600/40 transition-all"></div>
                    <div class="relative z-10">
                        <div class="h-20 w-20 rounded-[2rem] bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center mb-10 shadow-2xl shadow-red-600/30 group-hover:scale-110 group-hover:-rotate-6 transition-all duration-500">
                            <i class="fa-solid fa-headset text-white text-3xl"></i>
                        </div>
                        <h4 class="text-white group-hover:text-slate-900 text-3xl font-black mb-4 transition-colors">Support</h4>
                        <p class="text-slate-400 group-hover:text-slate-600 leading-relaxed font-medium transition-colors">Dukungan purna jual dengan ketersediaan helm, aksesori, dan apparel resmi Yamaha.</p>
                    </div>
                </div>
            </div>

            <div class="relative rounded-[4rem] overflow-hidden bg-white shadow-[0_60px_100px_-20px_rgba(0,0,0,0.3)]">
                <div class="grid grid-cols-1 lg:grid-cols-2">
                    <div class="p-12 md:p-24 relative overflow-hidden">
                        <div class="absolute top-0 right-0 opacity-[0.03] -mr-20 -mt-20">
                            <i class="fa-solid fa-shield-check text-[20rem]"></i>
                        </div>
                        
                <div class="max-w-4xl relative">
                    <div class="inline-flex items-center gap-2 mb-6">
                        <span class="h-px w-6 bg-red-600"></span>
                        <span class="text-red-600 font-black text-xs uppercase tracking-[0.5em]">Authorized Claim Shop (ACS)</span>
                    </div>
                            
                            <h4 class="text-slate-900 text-4xl md:text-6xl font-black leading-[0.9] mb-10 italic">
                                FASILITAS RESMI <br/>
                                <span class="text-blue-900">BERSTANDAR YAMAHA.</span>
                            </h4>
                            <p class="text-slate-600 text-xl leading-relaxed mb-12 font-medium">
                                Sebagai pemegang lisensi resmi <span class="text-red-600 font-bold">ACS</span>, kami memiliki fasilitas dan kapabilitas untuk menangani klaim garansi serta perawatan sepeda motor sesuai standar Yamaha Indonesia.
                            </p>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-50 flex items-center justify-center border border-slate-100 shadow-sm text-blue-900">
                                        <i class="fa-solid fa-microchip"></i>
                                    </div>
                                    <span class="text-slate-900 font-bold">Pemeriksaan Standar Yamaha</span>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-50 flex items-center justify-center border border-slate-100 shadow-sm text-blue-900">
                                        <i class="fa-solid fa-medal"></i>
                                    </div>
                                    <span class="text-slate-900 font-bold">Tim Servis Profesional</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="relative min-h-[400px] lg:h-auto overflow-hidden group">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/bengkel.png" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-[2s]" />
                        <div class="absolute inset-0 bg-gradient-to-r from-white via-white/20 to-transparent hidden lg:block"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-blue-900/40 to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 md:py-48 relative overflow-hidden bg-white">
        <div class="absolute inset-0">
            <div class="absolute top-0 right-0 w-[60%] h-[60%] bg-blue-600/10 blur-[120px] animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-[60%] h-[60%] bg-red-600/5 blur-[120px] animate-pulse" style="animation-delay: 2s"></div>
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(#003580 1px, transparent 1px), linear-gradient(90deg, #003580 1px, transparent 1px); background-size: 60px 60px;"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="relative rounded-[4rem] bg-slate-50 border border-slate-200 p-12 md:p-24 overflow-hidden group shadow-2xl shadow-slate-200/50">
                <div class="absolute -right-20 -bottom-20 opacity-[0.05] group-hover:opacity-[0.08] group-hover:-rotate-12 transition-all duration-[2s] pointer-events-none text-slate-900">
                    <i class="fa-solid fa-engine text-[30rem]"></i>
                </div>
                
                <div class="max-w-4xl relative">
                    <div class="inline-flex items-center gap-4 mb-8">
                        <span class="h-px w-12 bg-red-600"></span>
                        <span class="text-red-600 font-black text-xs uppercase tracking-[0.5em]">Our Legacy Since 2006</span>
                    </div>
                    
                    <h2 class="text-slate-900 text-6xl md:text-8xl font-black tracking-tighter leading-[0.85] mb-12 italic">
                        DIRANCANG UNTUK <br/>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-800 via-blue-900 to-red-600">KEUNGGULAN.</span>
                    </h2>
                    
                    <p class="text-slate-600 text-xl md:text-2xl font-medium leading-relaxed mb-16 max-w-2xl">
                        Sebagai dealer resmi Yamaha 4S, kami berkomitmen memberikan layanan terbaik dan integritas tinggi bagi setiap pelanggan sejak 2006.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-8 mb-16">
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="group relative inline-flex items-center justify-center overflow-hidden rounded-3xl bg-blue-900 px-12 py-6 font-black text-white transition-all duration-300 shadow-2xl shadow-blue-900/30 hover:shadow-blue-900/50">
                            <div class="absolute inset-0 w-0 bg-red-600 transition-all duration-300 group-hover:w-full"></div>
                            <span class="relative flex items-center text-xl">
                                Hubungi Kami
                                <i class="fa-solid fa-paper-plane ml-3 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                            </span>
                        </a>
                        
                        <a href="<?php echo esc_url(home_url('/booking')); ?>" class="group flex items-center justify-center gap-4 bg-white border-2 border-slate-200 px-12 py-6 rounded-3xl font-black text-slate-900 text-xl hover:border-blue-900 hover:text-blue-900 transition-all duration-300 shadow-lg shadow-slate-200/50">
                            Booking Service
                            <i class="fa-solid fa-calendar-check opacity-30 group-hover:opacity-100 transition-opacity"></i>
                        </a>
                    </div>

                    <div class="flex flex-wrap gap-6 items-center border-t border-slate-200 pt-10">
                        <span class="text-slate-400 text-[11px] uppercase tracking-[0.4em] font-black">Ikuti Kami:</span>
                        <div class="flex gap-4">
                            <?php 
                            $socials = [
                                ['icon' => 'fa-instagram', 'color' => 'hover:bg-pink-600'],
                                ['icon' => 'fa-youtube', 'color' => 'hover:bg-red-600'],
                                ['icon' => 'fa-facebook-f', 'color' => 'hover:bg-blue-600'],
                                ['icon' => 'fa-tiktok', 'color' => 'hover:bg-black']
                            ];
                            foreach($socials as $social): ?>
                                <a href="#" class="h-10 w-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-slate-400 <?php echo $social['color']; ?> hover:text-white transition-all duration-300 shadow-sm">
                                    <i class="fa-brands <?php echo $social['icon']; ?> text-lg"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
 </div>
