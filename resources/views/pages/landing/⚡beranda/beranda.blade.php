<div>
    <!-- Hero Slider Section -->
    <section class="relative h-screen pt-20 z-10" x-data="{ currentSlide: 0, slides: 3 }" x-init="setInterval(() => { currentSlide = (currentSlide + 1) % slides }, 5000)">
        <!-- Slide 1 -->
        <div x-show="currentSlide === 0" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-1000" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="absolute inset-0 bg-cover bg-center"
            style="background-image: url('https://images.unsplash.com/photo-1591604021695-0c69b7c05981?w=1920');">
            <!-- Gradient Overlay from bottom to top -->
            <div class="absolute inset-0 bg-linear-to-t from-black via-black/40 to-transparent"></div>
            <div class="relative h-full flex items-end pb-24 md:pb-32">
                <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 w-full">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-7 lg:gap-12 items-end">
                        <!-- Title - Left -->
                        <div class="text-white text-center sm:text-center! md:text-center! lg:text-left!">
                            <h1 class="text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight">
                                Marketplace Haji dan Umroh Terpercaya
                            </h1>
                        </div>
                        <!-- Subtitle - Right -->
                        <div class="text-white mt-6 lg:mt-0 text-center sm:text-center! md:text-center! lg:text-left!">
                            <p class="text-md md:text-base lg:text-lg text-gray-200 leading-relaxed">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div x-show="currentSlide === 1" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-1000" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="absolute inset-0 bg-cover bg-center"
            style="background-image: url('https://images.unsplash.com/photo-1564769625905-50e93615e769?w=1920');">
            <!-- Gradient Overlay from bottom to top -->
            <div class="absolute inset-0 bg-linear-to-t from-black via-black/40 to-transparent"></div>
            <div class="relative h-full flex items-end pb-24 md:pb-32">
                <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 w-full">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-7 lg:gap-12 items-end">
                        <!-- Title - Left -->
                        <div class="text-white text-center sm:text-center! md:text-center! lg:text-left!">
                            <h1 class="text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight">
                                Perjalanan Ibadah yang Bermakna
                            </h1>
                        </div>
                        <!-- Subtitle - Right -->
                        <div class="text-white mt-6 lg:mt-0 text-center sm:text-center! md:text-center! lg:text-left!">
                            <p class="text-md md:text-base lg:text-lg text-gray-200 leading-relaxed">
                                Bersama kami, wujudkan perjalanan haji dan umroh yang penuh keberkahan dengan layanan
                                terpercaya dan profesional.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div x-show="currentSlide === 2" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-1000" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="absolute inset-0 bg-cover bg-center"
            style="background-image: url('https://images.unsplash.com/photo-1542816417-0983c9c9ad53?w=1920');">
            <!-- Gradient Overlay from bottom to top -->
            <div class="absolute inset-0 bg-linear-to-t from-black via-black/40 to-transparent"></div>
            <div class="relative h-full flex items-end pb-24 md:pb-32">
                <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 w-full">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-7 lg:gap-12 items-end">
                        <!-- Title - Left -->
                        <div class="text-white  text-center sm:text-center! md:text-center! lg:text-left!">
                            <h1 class="text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight">
                                Pendampingan Profesional
                            </h1>
                        </div>
                        <!-- Subtitle - Right -->
                        <div class="text-white  mt-6 lg:mt-0 text-center sm:text-center! md:text-center! lg:text-left!">
                            <p class="text-md md:text-base lg:text-lg text-gray-200 leading-relaxed">
                                Tim berpengalaman siap mendampingi setiap langkah perjalanan ibadah Anda dengan penuh
                                dedikasi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Arrows (hidden on small screens, visible md and up) -->
        <!-- Previous Button -->
        <button @click="currentSlide = currentSlide > 0 ? currentSlide - 1 : slides - 1"
            class="hidden md:flex absolute left-4 md:left-6 top-1/2 -translate-y-1/2 z-20 w-12 h-12 md:w-14 md:h-14 bg-black/25! hover:bg-black/50! rounded-full items-center justify-center transition-all duration-300 group">
            <svg class="w-6 h-6 md:w-7 md:h-7 text-white group-hover:scale-110 transition-transform" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <!-- Next Button -->
        <button @click="currentSlide = currentSlide < slides - 1 ? currentSlide + 1 : 0"
            class="hidden md:flex absolute right-4 md:right-6 top-1/2 -translate-y-1/2 z-20 w-12 h-12 md:w-14 md:h-14 bg-black/25! hover:bg-black/50! rounded-full items-center justify-center transition-all duration-300 group">
            <svg class="w-6 h-6 md:w-7 md:h-7 text-white group-hover:scale-110 transition-transform" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Slider Indicators -->
        <div class="absolute bottom-8 md:bottom-12 left-0 right-0 flex justify-center space-x-3 z-10">
            <template x-for="i in slides" :key="i">
                <button @click="currentSlide = i - 1"
                    class="w-2.5 h-2.5 md:w-3 md:h-3 rounded-full transition-all duration-300"
                    :class="currentSlide === i - 1 ? 'bg-white' : 'bg-white/50'"></button>
            </template>
        </div>


    </section>

    <!-- Challenge Understanding Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4!">
            <h2 class="text-3xl! md:text-4xl! font-bold text-center mb-12! md:mb-16!">Memahami Tantangan Lapangan demi
                Kenyamanan Jamaah</h2>

            <div class="grid grid-cols-1 lg:grid-cols-[4fr_6fr]! gap-8 lg:gap-12">
                <div class="order-2 lg:order-1 ">
                    <img src="https://images.unsplash.com/photo-1591604021695-0c69b7c05981?w=800" alt="Kaaba"
                        class="w-full h-64 md:h-80 lg:h-96 object-cover rounded-2xl shadow-lg">
                </div>

                <div class="order-1 lg:order-2 ">
                    <p class="text-gray-700 leading-relaxed">
                        Dalam perjalanan haji dan umroh, tidak semua kondisi bisa dikontrol sepenuhnya.
                    </p>

                    <ul class="mt-4">
                        <li class="flex items-start space-x-3 mt-1">
                            <span class="w-1.5 h-1.5 mt-1.5 rounded-full bg-gray-700 inline-block shrink-0"></span>
                            <span class="text-gray-700 leading-tight">Jamaah terpisah bukan karena tidak dilarang</span>
                        </li>
                        <li class="flex items-start space-x-3 mt-1">
                            <span class="w-1.5 h-1.5 mt-1.5 rounded-full bg-gray-700 inline-block shrink-0"></span>
                            <span class="text-gray-700 leading-tight">Area padat membuat pergerakan sulit
                                diprediksi</span>
                        </li>
                        <li class="flex items-start space-x-3 mt-1">
                            <span class="w-1.5 h-1.5 mt-1.5 rounded-full bg-gray-700 inline-block shrink-0"></span>
                            <span class="text-gray-700 leading-tight">Jamaah lansia memiliki keterbatasan fisik</span>
                        </li>
                        <li class="flex items-start space-x-3 mt-1">
                            <span class="w-1.5 h-1.5 mt-1.5 rounded-full bg-gray-700 inline-block shrink-0"></span>
                            <span class="text-gray-700 leading-tight">Mutowif tetap harus menjaga seluruh
                                rombongan</span>
                        </li>
                    </ul>

                    <p class="font-semibold text-gray-900 mb-1 mt-3 text-lg!">Ini bukan soal salah siapa, tetapi
                        kenyataan di
                        lapangan.</p>
                    <p class="text-gray-700">Kondisi inilah yang membuat pendampingan jamaah membutuhkan
                        pendekatan yang lebih tenang dan terstruktur.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- System Role Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12! md:mb-16">Peran Haromain dalam Sistem
                Pendampingan Jamaah
            </h2>


            <p class="text-center text-gray-700 mt-12! max-w-7xl mx-auto leading-relaxed">
                Haromain dirancang untuk <span class="font-semibold text-gray-900">mendampingi proses perjalanan jamaah
                    secara menyeluruh</span>, mulai dari persiapan, pelaksanaan ibadah hingga kepulangan.
                Dalam pelaksanaannya di lapangan, <span class="font-semibold text-gray-900">peran mutowif tetap menjadi
                    inti pendampingan jamaah</span>. Haromain tidak mengambil alih peran tersebut, melainkan hadir
                sebagai alat bantu ketika kondisi tidak berjalan ideal. Dengan pendekatan ini, Haromain menjadi bagian
                dari sistem pendampingan yang lebih besar, membantu
                travel dan mutowif bekerja lebih tenang, tanpa mengganggu alur kerja yang sudah ada.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12!">
                <!-- Card 1 -->
                <div class="bg-white p-6 rounded-2xl text-center">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Mutowif tetap memegang kendali utama</h3>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-6 rounded-2xl text-center">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Haromain digunakan hanya saat dibutuhkan</h3>
                </div>

                <!-- Card 3 -->
                <div class="bg-white p-6 rounded-2xl text-center">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Tidak mengubah SOP travel yang sudah berjalan</h3>
                </div>
            </div>
            <p class="text-center text-gray-700 mt-12! max-w-7xl mx-auto leading-relaxed">
                Dengan pendekatan ini, Haromain menjadi bagian dari sistem pendampingan yang lebih besar, membantu
                travel dan mutowif bekerja lebih tenang, tanpa mengganggu alur kerja yang sudah ada.
            </p>
        </div>
    </section>

    <!-- About Haromain Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12!">Kenal Lebih dalam Tentang Haromain</h2>

            <div class="bg-cover bg-center rounded-3xl p-8 md:p-16 shadow-xl mb-8 min-h-70 flex items-center justify-center"
                style="background-image: url('{{ asset('assets/background/bgTentangHaromain.png') }}');">
                <div class="bg-white px-8 py-8 md:px-16 md:py-12 rounded-3xl shadow-2xl max-w-2xl">
                    <img src="{{ asset('assets/logo/Logo-black.svg') }}" alt="Haromain Logo"
                        class="h-25 md:h-30 mx-auto">
                </div>
            </div>

            <p class="text-gray-800 leading-relaxed text-center max-w-7xl mx-auto mb-16 mt-10!">
                Haromain adalah platform pendampingan jamaah haji dan umroh yang dikembangkan dari pengalaman serta
                kondisi nyata di lapangan. Kami memahami bahwa dalam pendampingan jamaah, tidak semua proses selalu
                berjalan ideal. Mutowif memegang peran penting dengan tanggung jawab yang besar, sementara travel
                memiliki SOP yang sudah terbangun dan perlu dijaga. Karena itu, Haromain hadir bukan untuk
                menggantikan peran yang ada, melainkan untuk melengkapi dan mendukungnya. Haromain menyatukan proses
                pendampingan jamaah mulai dari persiapan sebelum keberangkatan, pendampingan selama perjalanan
                berlangsung, hingga menjaga hubungan setelah kepulangan, dalam satu platform yang tenang, sederhana,
                dan mudah digunakan.
            </p>


        </div>
    </section>

    <section class="py-2 md:py-2!  bg-amber-50!">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Haromain Journey -->
            <div class="mb-16! mt-16!">
                <h3 class="text-3xl md:text-4xl font-bold text-center mb-8! text-amber-400">Haromain: Bersama Jamaah di
                    Setiap Tahapan Ibadah</h3>
                <p class="text-center text-gray-600 mb-12 max-w-7xl mx-auto">
                    Pendampingan jamaah tidak hanya terjadi saat berada di tanah suci.<br>
                    Haromain hadir untuk mendampingi perjalanan jamaah secara menyeluruh, mulai dari saat calon jamaah
                    ragu mendaftar, berlanjut ke proses persiapan keberangkatan, pendampingan selama perjalanan
                    berlangsung, hingga jamaah kembali ke tanah air. Semua proses tersebut terhubung dalam satu alur
                    pendampingan yang rapi dan berkesinambungan.
                </p>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 md:py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">Fitur Unggulan Haromain</h2>
            <p class="text-center text-gray-600 mb-12! md:mb-16!">Dirancang untuk mendampingi travel dan jamaah di
                setiap
                tahapan perjalanan Haji & Umroh.</p>

            <!-- Feature A -->
            <div class="mb-16">

                <div class="grid grid-cols-1 lg:grid-cols-[4fr_6fr]! gap-8 lg:gap-12 items-start">
                    <div>
                        <img src="https://images.unsplash.com/photo-1591604021695-0c69b7c05981?w=600"
                            alt="Sebelum Keberangkatan"
                            class="w-full h-96! md:h-96 object-cover rounded-2xl shadow-lg">
                    </div>

                    <div class="space-y-6">
                        <div>
                            <h3 class="text-2xl md:text-3xl font-bold mb-4!">A. Sebelum Keberangkatan</h3>
                            <h4 class="text-xl font-bold mb-4 text-gray-900">Marketplace Haji & Umroh</h4>
                            <p class="text-gray-700 leading-relaxed">
                                Membantu travel menjangkau lebih banyak calon jamaah melalui tampilan paket yang rapi
                                dan mudah dipahami. Jamaah lebih percaya diri memilih travel, travel mendapatkan
                                exposure tanpa promosi agresif.
                            </p>
                        </div>

                        <div>
                            <h4 class="text-xl font-bold mb-4 text-gray-900">Manajemen Persiapan Jamaah</h4>
                            <p class="text-gray-700 mb-3">Mengelola kesiapan jamaah dalam satu tempat:</p>
                            <ul class="">
                                <li class="flex items-start space-x-3">
                                    <span
                                        class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>

                                    <span class="text-gray-700">Data dan administrasi jamaah</span>
                                </li>
                                <li class="flex items-start space-x-3">
                                    <span
                                        class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>

                                    <span class="text-gray-700">Informasi pembayaran</span>
                                </li>
                                <li class="flex items-start space-x-3">
                                    <span
                                        class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>

                                    <span class="text-gray-700">Jadwal dan kebutuhan persiapan</span>
                                </li>
                            </ul>
                            <p class="text-gray-700 mt-4">Travel dan mutowif dapat lebih fokus pada pendampingan, bukan
                                pekerjaan administratif berulang.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feature B -->
            <div class="mb-16">
                <h3 class="text-2xl md:text-3xl font-bold mb-8">B. Saat Perjalanan</h3>

                <div class="grid grid-cols-1 lg:grid-cols-[6fr_4fr]! gap-8 lg:gap-12 items-start">
                    <div class="space-y-6 order-2 lg:order-1">
                        <div>
                            <h4 class="text-xl font-bold mb-4 text-gray-900">Handling Lapangan (Live Tracking)</h4>
                            <p class="text-gray-700 mb-3">Digunakan saat kondisi lapangan tidak ideal, seperti:</p>
                            <ul class="">
                                <li class="flex items-start space-x-3">
                                    <span
                                        class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>
                                    <span class="text-gray-700">City tour</span>
                                </li>
                                <li class="flex items-start space-x-3">
                                    <span
                                        class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>
                                    <span class="text-gray-700">Area sangat padat</span>
                                </li>
                                <li class="flex items-start space-x-3">
                                    <span
                                        class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>
                                    <span class="text-gray-700">Jamaah terpisah dari rombongan</span>
                                </li>
                            </ul>
                            <p class="text-gray-700 mt-4">Membantu mutowif melihat gambaran kondisi jamaah tanpa
                                meninggalkan rombongan utama.</p>
                        </div>

                        <div>
                            <h4 class="text-xl font-bold mb-4 text-gray-900">Voice Meet</h4>
                            <p class="text-gray-700 mb-3">Membantu komunikasi kelompok:</p>
                            <ul class="">
                                <li class="flex items-start space-x-3">
                                    <span
                                        class="w-1.5 h-1.5 mt-1.5 rounded-full bg-gray-700 inline-block shrink-0"></span>
                                    <span class="text-gray-700">Saat Manasik</span>
                                </li>
                                <li class="flex items-start space-x-3">
                                    <span
                                        class="w-1.5 h-1.5 mt-1.5 rounded-full bg-gray-700 inline-block shrink-0"></span>
                                    <span class="text-gray-700">Briefing sebelum keberangkatan</span>
                                </li>
                                <li class="flex items-start space-x-3">
                                    <span
                                        class="w-1.5 h-1.5 mt-1.5 rounded-full bg-gray-700 inline-block shrink-0"></span>
                                    <span class="text-gray-700">Koordinasi selama perjalanan</span>
                                </li>
                                <li class="flex items-start space-x-3">
                                    <span
                                        class="w-1.5 h-1.5 mt-1.5 rounded-full bg-gray-700 inline-block shrink-0"></span>
                                    <span class="text-gray-700">Kegiatan ibadah Umrah & Haji</span>
                                </li>
                            </ul>
                            <p class="text-gray-700 mt-4">Informasi tersampaikan lebih merata tanpa harus selalu
                                berkumpul secara fisik.</p>
                        </div>
                    </div>

                    <div class="order-1 lg:order-2">
                        <img src="https://images.unsplash.com/photo-1564769625905-50e93615e769?w=600"
                            alt="Saat Perjalanan" class="w-full h-96 md:h-96 object-cover rounded-2xl shadow-lg">
                    </div>
                </div>
            </div>

            <!-- Feature C -->
            <div>

                <div class="grid grid-cols-1 lg:grid-cols-[4fr_6fr]! gap-8 lg:gap-12 items-center">
                    <div>
                        <img src="https://images.unsplash.com/photo-1542816417-0983c9c9ad53?w=600"
                            alt="Setelah Kepulangan" class="w-full h-96 md:h-96 object-cover rounded-2xl shadow-lg">
                    </div>

                    <div class="space-y-6">
                        <h3 class="text-2xl md:text-3xl font-bold mb-6">C. Setelah Kepulangan</h3>

                        <h4 class="text-xl font-bold text-gray-900">Komunitas Jamaah</h4>
                        <p class="text-gray-700 leading-relaxed">
                            Pendampingan tidak berhenti saat perjalanan selesai. Haromain membantu:
                        </p>
                        <ul class="">
                            <li class="flex items-start space-x-3">
                                <span class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>
                                <span class="text-gray-700">Menjaga silaturahmi jamaah</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>
                                <span class="text-gray-700">Berbagi pengalaman</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>
                                <span class="text-gray-700">Membangun hubungan jangka panjang dengan travel</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Target Users Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">Siapa yang Terbantu oleh Haromain?</h2>
            <p class="text-center text-gray-600 mb-12! md:mb-16!">Haromain dirancang untuk memberikan manfaat nyata
                bagi
                seluruh pihak dalam ekosistem Haji & Umroh.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Travel -->
                <div class="group">
                    <div
                        class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mb-6 group-hover:bg-amber-200 transition-colors">
                        <svg class="w-10 h-10 text-amber-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Travel</h3>
                    <p class="text-gray-600 leading-relaxed">Operasional perjalanan menjadi lebih tertata dengan beban
                        komunikasi yang jauh berkurang.</p>
                </div>

                <!-- Mutowif -->
                <div class="group">
                    <div
                        class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mb-6 group-hover:bg-amber-200 transition-colors">
                        <svg class="w-10 h-10 text-amber-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Mutowif</h3>
                    <p class="text-gray-600 leading-relaxed">Dapat lebih fokus mendampingi jamaah tanpa tekanan
                        operasional yang berlebihan.</p>
                </div>

                <!-- Jamaah -->
                <div class="group">
                    <div
                        class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mb-6 group-hover:bg-amber-200 transition-colors">
                        <svg class="w-10 h-10 text-amber-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Jamaah</h3>
                    <p class="text-gray-600 leading-relaxed">Merasa lebih aman karena pendampingan dan informasi
                        perjalanan lebih terjaga.</p>
                </div>

                <!-- Keluarga -->
                <div class="group">
                    <div
                        class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mb-6 group-hover:bg-amber-200 transition-colors">
                        <svg class="w-10 h-10 text-amber-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Keluarga</h3>
                    <p class="text-gray-600 leading-relaxed">Mendapat gambaran kondisi jamaah secara ringkas sehingga
                        lebih tenang selama menunggu.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Conditions Section -->
    <section class="py-16 md:py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">

            <div class="grid grid-cols-1 lg:grid-cols-[4fr_6fr]! gap-8 lg:gap-12 items-center">
                <div>
                    <img src="https://images.unsplash.com/photo-1542816417-0983c9c9ad53?w=600" alt="Masjid Nabawi"
                        class="w-full h-64 md:h-64 object-cover rounded-2xl shadow-lg">
                </div>

                <div class="">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4!">Kondisi Penggunaan Haromain</h2>

                    <p class="text-gray-700 leading-relaxed mb-4!">Haromain hadir ketika kondisi perjalanan tidak
                        ideal,
                        misalnya saat:</p>

                    <ul class="">
                        <li class="flex items-start space-x-3">
                            <span class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>

                            <span class="text-gray-700">Jamaah mengikuti city tour</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <span class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>

                            <span class="text-gray-700">Berada di area yang padat</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <span class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>

                            <span class="text-gray-700">Mendampingi jamaah lansia</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <span class="w-1.5 h-1.5 mt-2 rounded-full bg-gray-700 inline-block shrink-0"></span>

                            <span class="text-gray-700">Menghadapi situasi darurat ringan</span>
                        </li>
                    </ul>

                    <p class="text-gray-700 leading-relaxed font-medium mt-4!">
                        Bukan untuk setiap waktu, tetapi untuk memastikan pendampingan tetap optimal saat dibutuhkan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 md:mb-16!">Mitra Travel Haromain</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12 items-center">
                <div
                    class="flex items-center justify-center p-6 bg-white rounded-xl hover:shadow-lg transition-shadow">
                    <img src="{{ asset('assets/konten/contoh1.png') }}" alt="Nurani Tours" class="max-w-full h-auto">
                </div>
                <div
                    class="flex items-center justify-center p-6 bg-white rounded-xl hover:shadow-lg transition-shadow">
                    <img src="{{ asset('assets/konten/contoh2.png') }}" alt="Sacred Journey"
                        class="max-w-full h-auto">
                </div>
                <div
                    class="flex items-center justify-center p-6 bg-white rounded-xl hover:shadow-lg transition-shadow">
                    <img src="{{ asset('assets/konten/contoh3.png') }}" alt="Safa Marwa Travel"
                        class="max-w-full h-auto">
                </div>
                <div
                    class="flex items-center justify-center p-6 bg-white rounded-xl hover:shadow-lg transition-shadow">
                    <img src="{{ asset('assets/konten/contoh4.png') }}" alt="Destination Mekkah"
                        class="max-w-full h-auto">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-12 md:py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-4!">Apa Kata Mereka Tentang Kami</h2>
            <p class="text-center text-gray-600 mb-12! md:mb-16!">Pengalaman nyata pelanggan yang telah merasakan
                manfaat dari Haromain.</p>

            <div class="relative" x-data="{ currentSlide: 0, totalSlides: 3 }" x-init="setInterval(() => { currentSlide = (currentSlide + 1) % totalSlides }, 5000)">
                <div class="min-h-80! md:min-h-72! lg:min-h-72! flex items-stretch relative">
                    {{-- TEST --}}
                    <!-- Slide 1 -->
                    <div x-show="currentSlide === 0" x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full absolute inset-0"
                        style="position: absolute;">
                        <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col h-full">
                            <p class="text-gray-700 leading-relaxed mb-6 italic flex-1 line-clamp-7!">
                                "HAROMAIN membantu kami menjaga standar SOP pendampingan tanpa harus menambah beban tim.
                                Semua proses pendampingan jamaah jadi lebih rapi."
                            </p>
                            <div class="flex items-center">
                                <div
                                    class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    A</div>
                                <div class="ml-4">
                                    <p class="font-bold text-gray-900">Ahmad Fauzi</p>
                                    <p class="text-sm text-gray-600">Travel Owner</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col h-full">
                            <p class="text-gray-700 leading-relaxed mb-6 italic flex-1 line-clamp-7!">
                                "Sebelum berangkat, saya sering bingung harus mempersiapkan apa. Dengan HAROMAIN, semua
                                terasa jelas dan tidak kelebihan Sebelum berangkat, saya sering bingung harus
                                mempersiapkan apa. Dengan HAROMAIN, semua
                                terasa jelas dan tidak kelebihan saya sering bingung harus
                                mempersiapkan apa. Dengan HAROMAIN, semua
                                terasa jelas dan tidak kelebihan."
                            </p>
                            <div class="flex items-center">
                                <div
                                    class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    S</div>
                                <div class="ml-4">
                                    <p class="font-bold text-gray-900">Siti Aminah</p>
                                    <p class="text-sm text-gray-600">Jamaah</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col h-full">
                            <p class="text-gray-700 leading-relaxed mb-6 italic flex-1 line-clamp-7!">
                                "Yang kami sukai dari HAROMAIN adalah pendekatannya yang realistis. Aplikasi ini
                                memahami
                                kondisi di lapangan."
                            </p>
                            <div class="flex items-center">
                                <div
                                    class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    H</div>
                                <div class="ml-4">
                                    <p class="font-bold text-gray-900">H. Ridwan Maulana</p>
                                    <p class="text-sm text-gray-600">Mutowif</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Slide 2 -->
                    <div x-show="currentSlide === 1" x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full absolute inset-0"
                        style="position: absolute;">
                        <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col h-full">
                            <p class="text-gray-700 leading-relaxed mb-6 italic flex-1 line-clamp-7!">
                                "Fitur tracking sangat membantu kami memantau kondisi jamaah, terutama yang lansia.
                                Keluarga
                                di rumah juga lebih tenang."
                            </p>
                            <div class="flex items-center">
                                <div
                                    class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    B</div>
                                <div class="ml-4">
                                    <p class="font-bold text-gray-900">Budi Santoso</p>
                                    <p class="text-sm text-gray-600">Tour Leader</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col h-full">
                            <p class="text-gray-700 leading-relaxed mb-6 italic flex-1 line-clamp-7!">
                                "Pendampingan yang terstruktur membuat perjalanan ibadah kami lebih khusyuk. Tidak ada
                                kebingungan soal jadwal atau lokasi."
                            </p>
                            <div class="flex items-center">
                                <div
                                    class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    F</div>
                                <div class="ml-4">
                                    <p class="font-bold text-gray-900">Fatimah Zahra</p>
                                    <p class="text-sm text-gray-600">Jamaah</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col h-full">
                            <p class="text-gray-700 leading-relaxed mb-6 italic flex-1 line-clamp-7!">
                                "Platform yang sangat membantu koordinasi antar tim. Komunikasi dengan jamaah jadi lebih
                                efisien dan terdokumentasi."
                            </p>
                            <div class="flex items-center">
                                <div
                                    class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    D</div>
                                <div class="ml-4">
                                    <p class="font-bold text-gray-900">Dedi Kurniawan</p>
                                    <p class="text-sm text-gray-600">Travel Manager</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Slide 3 -->
                    <div x-show="currentSlide === 2" x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full absolute inset-0"
                        style="position: absolute;">
                        <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col h-full">
                            <p class="text-gray-700 leading-relaxed mb-6 italic flex-1 line-clamp-7!">
                                "Sebagai keluarga jamaah, kami sangat terbantu bisa memantau perjalanan orang tua kami
                                secara real-time. Sangat menenangkan."
                            </p>
                            <div class="flex items-center">
                                <div
                                    class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    R</div>
                                <div class="ml-4">
                                    <p class="font-bold text-gray-900">Rina Kusuma</p>
                                    <p class="text-sm text-gray-600">Keluarga Jamaah</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col h-full">
                            <p class="text-gray-700 leading-relaxed mb-6 italic flex-1 line-clamp-7!">
                                "Manajemen persiapan yang rapi membuat kami lebih fokus pada kualitas layanan, bukan
                                administrasi yang berulang-ulang."
                            </p>
                            <div class="flex items-center">
                                <div
                                    class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    I</div>
                                <div class="ml-4">
                                    <p class="font-bold text-gray-900">Irfan Hakim</p>
                                    <p class="text-sm text-gray-600">Travel Director</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col h-full">
                            <p class="text-gray-700 leading-relaxed mb-6 italic flex-1 line-clamp-7!">
                                "Alhamdulillah, perjalanan umroh kami berjalan lancar. HAROMAIN membantu kami tetap
                                terhubung dengan rombongan sepanjang waktu."
                            </p>
                            <div class="flex items-center">
                                <div
                                    class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    M</div>
                                <div class="ml-4">
                                    <p class="font-bold text-gray-900">Muhammad Ali</p>
                                    <p class="text-sm text-gray-600">Jamaah</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Navigation -->
                <div class="flex justify-center items-center space-x-4 mt-8">
                    <button @click="currentSlide = currentSlide > 0 ? currentSlide - 1 : totalSlides - 1"
                        class="w-10 h-10 rounded-full bg-white shadow-md flex items-center justify-center hover:bg-gray-50 transition">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <div class="flex space-x-2">
                        <template x-for="i in totalSlides" :key="i">
                            <button @click="currentSlide = i - 1" class="w-2.5 h-2.5 rounded-full transition-all"
                                :class="currentSlide === i - 1 ? 'bg-amber-500! w-8' : 'bg-gray-300'"></button>
                        </template>
                    </div>
                    <button @click="currentSlide = currentSlide < totalSlides - 1 ? currentSlide + 1 : 0"
                        class="w-10 h-10 rounded-full bg-white shadow-md flex items-center justify-center hover:bg-gray-50 transition">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">Pertanyaan Umum</h2>
            <p class="text-center text-gray-600 mb-12! md:mb-16!">Beberapa pertanyaan yang sering muncul terkait
                Haromain
                dan cara penggunaannya.</p>

            <div class="max-w-3xl mx-auto space-y-4" x-data="{ openFaq: 0 }">
                <!-- FAQ 1 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button @click="openFaq = openFaq === 1 ? 0 : 1"
                        class="w-full px-6 py-4 text-left bg-white hover:bg-gray-50 transition flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Apakah aplikasi Haromain Berbayar?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': openFaq === 1 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 1" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Haromain dapat digunakan sesuai kebutuhan. Skema penggunaan disesuaikan dengan layanan yang
                            dipilih dan bentuk kerja sama yang telah disepakati. Untuk detailnya, tim Haromain akan
                            mendiskusikannya secara langsung agar sesuai dengan kebutuhan travel.
                        </p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button @click="openFaq = openFaq === 2 ? 0 : 2"
                        class="w-full px-6 py-4 text-left bg-white hover:bg-gray-50 transition flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Apakah Haromain mengganti peran mutowif?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': openFaq === 2 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 2" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Tidak. Haromain hadir sebagai alat bantu untuk mendampingi mutowif, bukan menggantikan
                            perannya. Mutowif tetap menjadi pemandu utama dalam perjalanan jamaah.
                        </p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button @click="openFaq = openFaq === 3 ? 0 : 3"
                        class="w-full px-6 py-4 text-left bg-white hover:bg-gray-50 transition flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Apakah Haromain harus digunakan setiap saat?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': openFaq === 3 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 3" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Tidak. Haromain digunakan saat dibutuhkan, terutama ketika kondisi lapangan tidak ideal atau
                            saat diperlukan koordinasi lebih terstruktur.
                        </p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button @click="openFaq = openFaq === 4 ? 0 : 4"
                        class="w-full px-6 py-4 text-left bg-white hover:bg-gray-50 transition flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Apakah semua travel bisa bergabung dengan
                            Haromain?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': openFaq === 4 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 4" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Ya, semua travel yang bergerak di bidang haji dan umroh dapat bergabung. Haromain terbuka
                            untuk berbagai skala operasional travel.
                        </p>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button @click="openFaq = openFaq === 5 ? 0 : 5"
                        class="w-full px-6 py-4 text-left bg-white hover:bg-gray-50 transition flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Apakah keluarga bisa memantau jamaah?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': openFaq === 5 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 5" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Ya, keluarga dapat memantau kondisi jamaah melalui fitur yang disediakan, memberikan
                            ketenangan bagi keluarga di rumah.
                        </p>
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button @click="openFaq = openFaq === 6 ? 0 : 6"
                        class="w-full px-6 py-4 text-left bg-white hover:bg-gray-50 transition flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Bagaimana cara mendapatkan cashback atau
                            voucher?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': openFaq === 6 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 6" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Informasi mengenai program cashback dan voucher akan diinformasikan secara berkala. Pastikan
                            untuk mengikuti update dari Haromain.
                        </p>
                    </div>
                </div>

                <!-- FAQ 7 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button @click="openFaq = openFaq === 7 ? 0 : 7"
                        class="w-full px-6 py-4 text-left bg-white hover:bg-gray-50 transition flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Apakah data jamaah aman?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': openFaq === 7 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 7" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Ya, keamanan data adalah prioritas utama. Haromain menggunakan sistem keamanan berlapis
                            untuk melindungi informasi jamaah.
                        </p>
                    </div>
                </div>

                <!-- FAQ 8 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button @click="openFaq = openFaq === 8 ? 0 : 8"
                        class="w-full px-6 py-4 text-left bg-white hover:bg-gray-50 transition flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Apakah Haromain cocok untuk jamaah lansia?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': openFaq === 8 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 8" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Ya sangat cocok. Haromain justru dirancang dengan mempertimbangkan jamaah lansia yang
                            membutuhkan perhatian lebih dalam pendampingan.
                        </p>
                    </div>
                </div>

                <!-- FAQ 9 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button @click="openFaq = openFaq === 9 ? 0 : 9"
                        class="w-full px-6 py-4 text-left bg-white hover:bg-gray-50 transition flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Apakah Haromain cocok untuk jamaah muda?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': openFaq === 9 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openFaq === 9" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Tentu. Jamaah muda cenderung lebih mandiri dan familiar dengan teknologi, sehingga Haromain
                            dapat membantu mereka tetap terkoordinasi dengan rombongan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">

            <div class="grid grid-cols-1 lg:grid-cols-[4fr_6fr]! gap-8 lg:gap-12  mb-16">
                <div>
                    <img src="https://images.unsplash.com/photo-1542816417-0983c9c9ad53?w=600" alt="Couple Planning"
                        class="w-full h-64 md:h-80 object-cover rounded-2xl shadow-lg">
                </div>

                <div class="">
                    <h2 class="text-2xl md:text-3xl font-bold mb-4!">Cara Memulai</h2>
                    <h3 class="text-1xl md:text-2xl font-bold text-gray-900 mb-4!">Mulai dari Satu Rombongan Perjalanan
                    </h3>
                    <p class="text-gray-700 leading-relaxed">
                        Haromain dapat mulai digunakan secara bertahap, cukup dari satu rombongan perjalanan terlebih
                        dahulu. Penggunaannya bersifat fleksibel, sebagai alat bantu pendamping, tanpa mengubah SOP
                        travel yang sudah berjalan.
                    </p>
                    <a href="#"
                        class="inline-block bg-amber-400 hover:bg-amber-500 text-white px-8 py-3 rounded-lg font-semibold shadow-lg transition-all duration-300 hover:scale-105 mt-3!">
                        Diskusi Kebutuhan Lapangan
                    </a>
                </div>
            </div>

            <!-- Final CTA Banner -->
            <div class="bg-linear-to-r from-amber-400! to-amber-500! rounded-3xl p-8 md:p-12 text-center shadow-2xl">
                <h3 class="text-2xl md:text-4xl font-bold text-white mb-6">Ibadah Lebih Aman, Travel Lebih Profesional
                </h3>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#"
                        class="inline-block bg-white text-amber-600 px-8 py-3 rounded-lg font-semibold shadow-lg hover:bg-gray-100 transition-all duration-300 hover:scale-105">
                        Daftar Paket Umroh via Haromain
                    </a>
                    <a href="#"
                        class="inline-block bg-amber-700 text-white px-8 py-3 rounded-lg font-semibold shadow-lg hover:bg-amber-800 transition-all duration-300 hover:scale-105">
                        Diskusi Kerjasama Travel
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
