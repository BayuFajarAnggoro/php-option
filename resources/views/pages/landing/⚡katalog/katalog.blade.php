<div class="bg-gray-100 min-h-screen">
    <!-- Banner Katalog -->
    <div class="relative w-full h-56 md:h-64 lg:h-72  ">
        <img src="https://images.unsplash.com/photo-1591604021695-0c69b7c05981?w=600" alt="Kabah"
            class="absolute inset-0 w-full h-full object-cover object-center" />
        <div class="absolute inset-0 h-full bg-linear-to-t from-black via-black/40 to-transparent"></div>
        <div class="max-w-7xl mx-auto  h-56 py-8 flex items-end">
            <h1 class="relative z-10 text-white text-3xl md:text-4xl font-bold mb-6 ml-3">Katalog</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Filter Sidebar -->
            <aside class="md:w-1/4! w-full bg-white rounded-xl shadow p-6 mb-6 md:mb-0 md:self-start">
                <h2 class="text-lg font-bold mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707l-6.414 6.414A2 2 0 0013 14.586V19a1 1 0 01-1.447.894l-2-1A1 1 0 019 18v-3.414a2 2 0 00-.293-1.293L2.293 6.707A1 1 0 012 6V4z" />
                    </svg>
                    Filter Paket
                </h2>
                <form class="space-y-6">
                    <!-- ... (filter form content remains unchanged) ... -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">Nama Paket</label>
                        <input type="text"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-amber-400! focus:border-amber-400! transition"
                            placeholder="Cari nama paket..." />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Kategori Paket</label>
                        <div class="flex flex-col gap-1">
                            <label class="flex items-center gap-2 text-sm bg-gray-100 px-2 py-1 rounded cursor-pointer">
                                <input type="checkbox"
                                    class="accent-amber-400 border-gray-300 rounded focus:ring-amber-400! checked:bg-amber-400!" />
                                Rekomendasi
                            </label>
                            <label class="flex items-center gap-2 text-sm bg-gray-100 px-2 py-1 rounded cursor-pointer">
                                <input type="checkbox"
                                    class="accent-amber-400 border-gray-300 rounded focus:ring-amber-400! checked:bg-amber-400!" />
                                Paling
                                diminati
                            </label>
                            <label class="flex items-center gap-2 text-sm bg-gray-100 px-2 py-1 rounded cursor-pointer">
                                <input type="checkbox"
                                    class="accent-amber-400 border-gray-300 rounded focus:ring-amber-400! checked:bg-amber-400!" />
                                Best Value
                            </label>
                            <label class="flex items-center gap-2 text-sm bg-gray-100 px-2 py-1 rounded cursor-pointer">
                                <input type="checkbox"
                                    class="accent-amber-400 border-gray-300 rounded focus:ring-amber-400! checked:bg-amber-400!" />
                                Favorit
                                Jamaah
                            </label>
                            <label class="flex items-center gap-2 text-sm bg-gray-100 px-2 py-1 rounded cursor-pointer">
                                <input type="checkbox"
                                    class="accent-amber-400 border-gray-300 rounded focus:ring-amber-400! checked:bg-amber-400!" />
                                Terbatas
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Bulan Keberangkatan</label>
                        <select
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-amber-400! focus:border-amber-400! transition">
                            <option>Maret 2026</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Harga Paket</label>
                        <div class="flex flex-col gap-1">
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="harga"
                                    class="accent-amber-400! border-gray-300 focus:ring-amber-400! checked:bg-amber-400!" />
                                ≤ 30
                                Juta
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="harga"
                                    class="accent-amber-400! border-gray-300 focus:ring-amber-400! checked:bg-amber-400!" />
                                30 -
                                40
                                Juta
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="harga"
                                    class="accent-amber-400! border-gray-300 focus:ring-amber-400! checked:bg-amber-400!" />
                                ≥ 40
                                Juta
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Kota / Bandara Keberangkatan</label>
                        <select
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-amber-400! focus:border-amber-400! transition">
                            <option>Kab. Jombang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Jarak Hotel ke Masjidil Haram</label>
                        <div class="flex flex-col gap-1">
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="jarak"
                                    class="accent-amber-400 border-gray-300 focus:ring-amber-400! checked:bg-amber-400!" />
                                ≤ 500
                                meter
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="jarak"
                                    class="accent-amber-400 border-gray-300 focus:ring-amber-400! checked:bg-amber-400!" />
                                500 -
                                1000 meter
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="jarak"
                                    class="accent-amber-400 border-gray-300 focus:ring-amber-400! checked:bg-amber-400!" />
                                ≥ 1000
                                meter
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Durasi Perjalanan</label>
                        <div class="flex flex-col gap-1">
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="durasi"
                                    class="accent-amber-400 border-gray-300 focus:ring-amber-400! checked:bg-amber-400!" />
                                9 Hari
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="durasi"
                                    class="accent-amber-400 border-gray-300 focus:ring-amber-400! checked:bg-amber-400!" />
                                10 - 15
                                Hari
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="durasi"
                                    class="accent-amber-400 border-gray-300 focus:ring-amber-400! checked:bg-amber-400!" />
                                ≥ 15
                                Hari
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Jenis Penerbangan</label>
                        <div class="flex flex-col gap-1">
                            <label class="flex items-center gap-2 text-sm bg-gray-100 px-2 py-1 rounded cursor-pointer">
                                <input type="checkbox"
                                    class="accent-amber-400 border-gray-300 rounded focus:ring-amber-400! checked:bg-amber-400!" />
                                Direct
                            </label>
                            <label class="flex items-center gap-2 text-sm bg-gray-100 px-2 py-1 rounded cursor-pointer">
                                <input type="checkbox"
                                    class="accent-amber-400 border-gray-300 rounded focus:ring-amber-400! checked:bg-amber-400!" />
                                Transit
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Maskapai Penerbangan</label>
                        <select
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-amber-400! focus:border-amber-400! transition">
                            <option>Saudi Emirates</option>
                        </select>
                    </div>
                    <div class="flex flex-col space-y-2 pt-4">
                        <button type="submit"
                            class="bg-amber-400! hover:bg-amber-500! text-white px-4 py-2 rounded-lg font-semibold w-full transition">Terapkan
                            Filter</button>
                        <button type="reset"
                            class="border-2 border-amber-400! text-amber-500! bg-white hover:bg-amber-50 px-4 py-2 rounded-lg font-semibold w-full transition">Reset</button>
                    </div>
                </form>
            </aside>

            <!-- Main Katalog Content -->
            <section class="md:w-3/4! w-full">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-2">
                    <div class="text-sm text-gray-600">Menampilkan 1 - 5 paket</div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-medium">Urutkan</span>
                        <select class="border border-gray-300 rounded! px-3 py-2 text-sm">
                            <option>Relevan</option>
                            <option>Paling Awal</option>
                            <option>Paling Akhir</option>
                            <option>Termurah</option>
                            <option>Termahal</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                    <!-- Paket Card 1 -->
                    @for ($x = 1; $x < 10; $x++)
                        <div class="bg-white rounded-xl shadow px-4 pb-4 border border-gray-300 flex flex-col">
                            <div class="relative -mx-4 mt-0 mb-2">
                                <!-- Border overlay above the image -->
                                <div
                                    class="absolute inset-0 rounded-t-xl border-t border-x border-gray-300 pointer-events-none z-10">
                                </div>
                                <img src="https://images.unsplash.com/photo-1564769625905-50e93615e769?w=600"
                                    alt="Paket" class="rounded-t-xl w-full h-40! object-cover relative z-0" />
                            </div>
                            <div class="flex justify-start mt-2 mb-2">
                                <span
                                    class="inline-flex items-center gap-1 bg-blue-600 text-white text-xs font-semibold px-5 py-2 rounded-full">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Rekomendasi
                                </span>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <h3 class="font-bold text-lg mb-2">Paket Umroh Hemat Ramadhan</h3>
                                <div class="text-sm text-gray-600 mb-1 flex items-center gap-2">
                                    <img src="{{ asset('assets/icon/bx-building.svg') }}" alt="">
                                    PT Nurani Tours
                                </div>
                                <div class="text-sm text-gray-600 mb-1 flex items-center gap-2">
                                    <img src="{{ asset('assets/icon/bx-calendar.svg') }}" alt="">
                                    10 Maret 2026 &bull; 9 Hari
                                </div>
                                <div class="text-sm text-gray-600 mb-1 flex items-center gap-2">
                                    <img src="{{ asset('assets/icon/bxs-plane-alt.svg') }}" alt="">
                                    Saudi Airlines (Direct)
                                </div>
                                <div class="text-sm text-gray-600 mb-1 flex items-center gap-2">
                                    <img src="{{ asset('assets/icon/bxs-map-pin.svg') }}" alt="">
                                    300 m ke Masjidil Haram
                                </div>

                                <div class="text-sm text-gray-600  flex items-center mt-2">
                                    Harga Mulai
                                </div>
                                <div class="font-bold text-black text-xl ">Rp 28.900.000</div>
                                <div class="text-amber-500 text-sm font-semibold">Cashback Rp 1.000.000</div>
                            </div>
                            <a wire:navigate href="{{ url('katalog/detail') }}"
                                class="mt-4 bg-amber-400! hover:bg-amber-500! text-white text-center font-semibold py-2 rounded">Lihat
                                Detail</a>
                        </div>
                    @endfor

                </div>
            </section>
        </div>
    </div>
    <!-- Promo Section -->
    <div class="max-w-7xl mx-auto px-4 pb-12">
        <hr class="mb-8">
        <div class="bg-white rounded-xl p-6 md:p-8 shadow mb-6">
            <p class="mb-4 text-gray-700 text-sm md:text-base">Sebagai bagian dari layanan Haromain, kami menyediakan
                program tambahan bagi jamaah yang mendaftar paket umroh melalui aplikasi Haromain.</p>
            <p class="mb-4 text-gray-700 text-sm md:text-base">Program ini meliputi:</p>
            <ul class="list-disc list-inside mb-4 text-gray-700 text-sm md:text-base">
                <li><b>Voucher Rp 1.000.000</b> sebagai potongan pembayaran paket umroh</li>
                <li><b>Voucher Rp 250.000</b> dengan mengajak pengguna lain mendaftar melalui Haromain</li>
            </ul>
            <p class="mb-6 text-gray-600 text-xs md:text-sm">Program berlaku sesuai ketentuan yang ditetapkan oleh
                Haromain.</p>
            <div class="bg-amber-400 rounded-xl p-6 md:p-8 flex flex-col items-center justify-center">
                <div class="text-white text-lg md:text-2xl! font-semibold text-center mb-4">Ibadah Lebih Aman, Travel
                    Lebih Profesional</div>
                <a href="#"
                    class="inline-block border border-white text-white px-6 py-2 rounded-lg font-semibold transition text-base">Daftar
                    Paket Umroh via Haromain</a>
            </div>
        </div>
    </div>
</div>
