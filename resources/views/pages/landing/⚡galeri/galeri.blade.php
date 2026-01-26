<div x-data="{
    showModal: false,
    videoId: null,
    openModal(id) {
        this.videoId = id;
        this.showModal = true;
        document.body.classList.add('overflow-hidden');
    },
    closeModal() {
        this.showModal = false;
        this.videoId = null;
        document.body.classList.remove('overflow-hidden');
    }
}">
    <!-- Banner -->
    <div class="relative w-full min-h-screen -mt-18">
        <!-- Background image -->
        <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=1200" alt="Galeri"
            class="absolute inset-0 w-full h-full object-cover object-center" />

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- CONTENT CONTAINER (SAMA DENGAN LAYOUT) -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 py-12 min-h-screen flex items-end">
            <div class="max-w-lg text-left">
                <h1 class="text-white text-3xl md:text-4xl font-bold mb-2">
                    Mendampingi Ibadah Jamaah
                </h1>
                <p class="text-white text-lg md:text-xl mb-4">
                    Haromain, Pendamping Ibadah Jamaah Dilapangan
                </p>
            </div>
        </div>
    </div>


    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl font-bold mb-2">Gambaran Penggunaan Haromain</h2>
            <p class="text-gray-600">Video-video berikut memberikan gambaran bagaimana Haromain digunakan dalam situasi
                sebenarnya.</p>
        </div>

        <!-- Dokumentasi Keberangkatan & Kepulangan -->
        <div class="mb-10">
            <h3 class="text-lg md:text-xl font-bold mb-4">Dokumentasi Keberangkatan & Kepulangan</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <template
                    x-for="video in [
                    {id: '3f-24xOWfDQ'},
                    {id: 'TpT8b8JFZ6E'},
                    {id: 'HQzbjtUKjeA'},
                    {id: 'vidChOfnbiU'}
                ]"
                    :key="video.id">
                    <div class="relative group cursor-pointer" @click="openModal(video.id)">
                        <img :src="'https://img.youtube.com/vi/' + video.id + '/hqdefault.jpg'"
                            class="rounded-xl w-full aspect-video object-cover shadow-lg group-hover:brightness-75 transition"
                            alt="Video Thumbnail">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="bg-black/60 rounded-full p-3">
                                <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Dokumentasi Ibadah di Tanah Suci -->
        <div>
            <h3 class="text-lg md:text-xl font-bold mb-4">Dokumentasi Ibadah di Tanah Suci</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <template
                    x-for="video in [
                     {id: '3f-24xOWfDQ'},
                    {id: 'TpT8b8JFZ6E'},
                    {id: 'HQzbjtUKjeA'},
                    {id: 'vidChOfnbiU'}
                ]"
                    :key="video.id">
                    <div class="relative group cursor-pointer" @click="openModal(video.id)">
                        <img :src="'https://img.youtube.com/vi/' + video.id + '/hqdefault.jpg'"
                            class="rounded-xl w-full aspect-video object-cover shadow-lg group-hover:brightness-75 transition"
                            alt="Video Thumbnail">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="bg-black/60 rounded-full p-3">
                                <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Dokumentasi Galeri Gambar -->
    <div class="max-w-7xl mx-auto px-4 pb-16" x-data="{
        show: false,
        src: '',
        scale: 1,
        open(src) {
            this.src = src;
            this.show = true;
            this.scale = 1;
            document.body.classList.add('overflow-hidden');
        },
        close() {
            this.show = false;
            this.src = '';
            document.body.classList.remove('overflow-hidden');
        },
        zoomIn() { if (this.scale < 3) this.scale += 0.2; },
        zoomOut() { if (this.scale > 0.5) this.scale -= 0.2; }
    }" x-ref="imgModal">
        <h3 class="text-lg md:text-xl font-bold mb-4">Dokumentasi Foto Jamaah & Kegiatan</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <template
                x-for="img in [
                {src: 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=600'},
                {src: 'https://images.unsplash.com/photo-1464983953574-0892a716854b?w=600'},
                {src: 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?w=600'},
                {src: 'https://images.unsplash.com/photo-1465101046530-73398c7f28ca?w=600'},
                {src: 'https://images.unsplash.com/photo-1519125323398-675f0ddb6308?w=600'},
                {src: 'https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?w=600'},
                {src: 'https://images.unsplash.com/photo-1519985176271-adb1088fa94c?w=600'}
            ]"
                :key="img.src">
                <div class="relative group cursor-pointer" @click="open(img.src)">
                    <img :src="img.src"
                        class="rounded-xl w-full aspect-4/3 object-cover shadow-lg group-hover:brightness-75 transition"
                        alt="Galeri Jamaah">
                    <div
                        class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <div class="bg-black/60 rounded-full p-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <!-- Modal Gambar (Zoomable) -->
        <div x-show="show" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/80"
            @click.self="close()">
            <div
                class="relative w-full max-w-2xl bg-black rounded-xl overflow-hidden flex flex-col items-center justify-center">
                <button @click="close()"
                    class="absolute top-2 right-2 z-10 bg-white/80 hover:bg-white text-gray-800 rounded-full p-2 shadow">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <div class="flex gap-2 absolute top-2 left-2 z-10">
                    <button @click="zoomOut()"
                        class="bg-white/80 hover:bg-white text-gray-800 rounded-full p-2 shadow"><svg class="w-6 h-6"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                        </svg></button>
                    <button @click="zoomIn()"
                        class="bg-white/80 hover:bg-white text-gray-800 rounded-full p-2 shadow"><svg class="w-6 h-6"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg></button>
                </div>
                <div class="flex-1 flex items-center justify-center w-full h-full">
                    <img :src="src"
                        :style="'transform: scale(' + scale +
                            '); transition: transform 0.2s; max-height: 70vh; max-width: 100%; margin:auto;'"
                        class="rounded-xl select-none" alt="Galeri Jamaah Zoomable">
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Video Player -->
    <div x-show="showModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/80"
        @click.self="closeModal()">
        <div class="relative w-full max-w-2xl aspect-video bg-black rounded-xl overflow-hidden">
            <button @click="closeModal()"
                class="absolute top-2 right-2 z-10 bg-white/80 hover:bg-white text-gray-800 rounded-full p-2 shadow">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <template x-if="videoId">
                <iframe :src="'https://www.youtube.com/embed/' + videoId + '?autoplay=1'" title="YouTube video player"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen class="w-full h-full"></iframe>
            </template>
        </div>
    </div>

    <!-- Modal Gambar (Zoomable) -->
    <div x-data="{
        show: false,
        src: '',
        scale: 1,
        open(src) {
            this.src = src;
            this.show = true;
            this.scale = 1;
            document.body.classList.add('overflow-hidden');
        },
        close() {
            this.show = false;
            this.src = '';
            document.body.classList.remove('overflow-hidden');
        },
        zoomIn() { if (this.scale < 3) this.scale += 0.2; },
        zoomOut() { if (this.scale > 0.5) this.scale -= 0.2; }
    }" x-ref="imgModal" x-init="$root.imgModal = $data">
        <div x-show="show" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/80"
            @click.self="close()">
            <div
                class="relative w-full max-w-2xl bg-black rounded-xl overflow-hidden flex flex-col items-center justify-center">
                <button @click="close()"
                    class="absolute top-2 right-2 z-10 bg-white/80 hover:bg-white text-gray-800 rounded-full p-2 shadow">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <div class="flex gap-2 absolute top-2 left-2 z-10">
                    <button @click="zoomOut()"
                        class="bg-white/80 hover:bg-white text-gray-800 rounded-full p-2 shadow"><svg class="w-6 h-6"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                        </svg></button>
                    <button @click="zoomIn()"
                        class="bg-white/80 hover:bg-white text-gray-800 rounded-full p-2 shadow"><svg class="w-6 h-6"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg></button>
                </div>
                <div class="flex-1 flex items-center justify-center w-full h-full">
                    <img :src="src"
                        :style="'transform: scale(' + scale +
                            '); transition: transform 0.2s; max-height: 70vh; max-width: 100%; margin:auto;'"
                        class="rounded-xl select-none" alt="Galeri Jamaah Zoomable">
                </div>
            </div>
        </div>
    </div>
</div>
