@extends('layouts.main')

@section('title', 'Home')

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white relative overflow-hidden">
    <!-- Particles Background -->
    <div id="tsparticles-hero" class="absolute inset-0 w-full h-full z-0"></div>
    <div class="relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 lg:py-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <!-- Hero Content -->
                <div data-aos="fade-right" data-aos-delay="100">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                        Rayon Tajur 6 – Semangat Kebersamaan
                    </h1>
                    <p class="text-lg md:text-xl mb-8 text-blue-100">
                        Membangun kebersamaan, mengembangkan potensi, dan meraih prestasi bersama dalam lingkungan belajar yang inspiratif.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="#about" class="bg-white text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-md font-medium text-lg transition duration-300">
                            Profil Rayon
                        </a>
                        <a href="#contact" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-600 px-6 py-3 rounded-md font-medium text-lg transition duration-300">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
                
                <!-- Hero Animation -->
                <div class="hidden lg:flex lg:justify-center lg:items-center" data-aos="fade-left" data-aos-delay="300">
                    <div class="relative w-full max-w-md">
                        <lottie-player 
                            src="https://assets2.lottiefiles.com/packages/lf20_1cazwtnc.json" 
                            background="transparent" 
                            speed="1" 
                            style="width: 100%;" 
                            loop 
                            autoplay>
                        </lottie-player>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Wave Shape Divider -->
        <div class="relative h-16 md:h-24 lg:h-32">
            <svg class="absolute bottom-0 w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                <path fill="#F9FAFB" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            </svg>
        </div>
    </div>
    <!-- Lottie Animation Script -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            tsParticles.load('tsparticles-hero', {
                fullScreen: { enable: false },
                background: { color: 'transparent' },
                particles: {
                    number: { value: 40, density: { enable: true, area: 800 } },
                    color: { value: ['#fff', '#3b82f6', '#60a5fa'] },
                    shape: { type: 'circle' },
                    opacity: { value: 0.4, random: true },
                    size: { value: 3, random: { enable: true, minimumValue: 1 } },
                    move: { enable: true, speed: 1, direction: 'none', outModes: 'out' },
                    links: { enable: true, distance: 120, color: '#fff', opacity: 0.2, width: 1 },
                },
                interactivity: {
                    events: {
                        onHover: { enable: true, mode: 'repulse' },
                        resize: true
                    },
                    modes: {
                        repulse: { distance: 80, duration: 0.4 }
                    }
                },
                detectRetina: true
            });
        });
    </script>
</div>
@endsection

@section('content')
<!-- About Section -->
<section id="about" class="py-12 md:py-20">
    <div class="text-center mb-12" data-aos="fade-up">
        <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 dark:text-white">Tentang Rayon Tajur 6</h2>
        <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
            Komunitas belajar yang solid dengan semangat kebersamaan dan prestasi
        </p>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
            <div data-aos="fade-right" data-aos-delay="100">
                <h3 class="text-2xl font-bold mb-4 text-blue-600 dark:text-blue-400">Identitas Rayon</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-6">
                    Rayon Tajur 6 adalah salah satu kelompok belajar di SMK Wikrama yang terdiri dari siswa-siswi 
                    pilihan dengan semangat kebersamaan yang kuat. Kami memiliki komitmen untuk saling mendukung 
                    dalam mencapai prestasi akademik dan non-akademik.
                </p>
                
                <h3 class="text-2xl font-bold mb-4 text-blue-600 dark:text-blue-400">Nilai-Nilai Kami</h3>
                <ul class="list-disc pl-5 text-gray-600 dark:text-gray-300 space-y-2">
                    <li>Kebersamaan dalam belajar dan berkembang</li>
                    <li>Integritas dan kejujuran dalam setiap tindakan</li>
                    <li>Semangat pantang menyerah menghadapi tantangan</li>
                    <li>Kreativitas dan inovasi dalam memecahkan masalah</li>
                    <li>Kepedulian terhadap sesama dan lingkungan</li>
                </ul>
            </div>
            
            <div class="rounded-lg overflow-hidden shadow-lg" data-aos="fade-left" data-aos-delay="200">
                <img src="{{ asset('image/Gedung Wikrama.jpg') }}" 
                     alt="School building" 
                     class="w-full h-auto">
            </div>
        </div>
    </div>
</section>

<!-- Pembimbing & Struktur -->
<section class="py-12 md:py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 dark:text-white">Pembimbing & Struktur Rayon</h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Mengenal sosok-sosok yang membimbing dan mengorganisir kegiatan Rayon Tajur 6
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Pembimbing Rayon -->
            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-blue-100 dark:bg-blue-900 rounded-full p-3 w-16 h-16 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Pembimbing Rayon</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Guru berpengalaman yang mendedikasikan waktu untuk membimbing dan mengarahkan seluruh anggota rayon dalam kegiatan akademik maupun non-akademik.
                </p>
            </div>
            
            <!-- Ketua & Wakil -->
            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300" data-aos="fade-up" data-aos-delay="200">
                <div class="bg-blue-100 dark:bg-blue-900 rounded-full p-3 w-16 h-16 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Ketua & Wakil Rayon</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Siswa terpilih yang memimpin dan mengkoordinasikan kegiatan rayon, menjadi penghubung antara anggota rayon dengan pembimbing dan pihak sekolah.
                </p>
            </div>
            
            <!-- Divisi-Divisi -->
            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300" data-aos="fade-up" data-aos-delay="300">
                <div class="bg-blue-100 dark:bg-blue-900 rounded-full p-3 w-16 h-16 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Divisi-Divisi</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Berbagai divisi seperti akademik, kebersihan, kedisiplinan, dan kreativitas yang membantu mengorganisir kegiatan dan program rayon secara terstruktur.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Kegiatan Rayon -->
<section class="py-12 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 dark:text-white">Kegiatan Rayon</h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Berbagai kegiatan yang memperkuat kebersamaan dan mengembangkan potensi anggota rayon
            </p>
        </div>
        
        @php
            $latestNews = \App\Models\News::where('status', 'published')
                ->latest('published_at')
                ->take(3)
                ->get();
        @endphp
        
        @if($latestNews->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($latestNews as $index => $news)
                    <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">
                        <div class="h-48 overflow-hidden">
                            @if($news->image)
                                <img src="{{ asset('storage/' . $news->image) }}" 
                                     alt="{{ $news->title }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <span class="text-sm text-blue-600 dark:text-blue-400 font-medium">{{ $news->category }}</span>
                            <h3 class="text-xl font-semibold my-2 text-gray-800 dark:text-white">{{ $news->title }}</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">
                                {{ \Illuminate\Support\Str::limit(strip_tags($news->content), 100) }}
                            </p>
                            <a href="{{ route('news.show', $news->slug) }}" class="inline-flex items-center text-blue-600 dark:text-blue-400 hover:underline">
                                Baca selengkapnya
                                <svg class="ml-1 w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-8 text-center" data-aos="fade-up">
                <div class="flex justify-center mb-4">
                    <svg class="w-16 h-16 text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">Belum Ada Kegiatan</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    Saat ini belum ada kegiatan rayon yang dipublikasikan. Silakan periksa kembali nanti.
                </p>
            </div>
        @endif
        
        <div class="text-center mt-10" data-aos="fade-up" data-aos-delay="100">
            <a href="{{ route('news.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Lihat Semua Berita
                <svg class="ml-2 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Prestasi -->
<section class="py-12 md:py-20 bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Prestasi Rayon Tajur 6</h2>
            <p class="text-lg text-blue-100 max-w-3xl mx-auto">
                Pencapaian yang membanggakan dari anggota rayon kami
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div data-aos="fade-up" data-aos-delay="100">
                <div class="text-4xl md:text-5xl font-bold mb-2">15+</div>
                <p class="text-blue-100">Prestasi Akademik</p>
            </div>
            
            <div data-aos="fade-up" data-aos-delay="200">
                <div class="text-4xl md:text-5xl font-bold mb-2">10+</div>
                <p class="text-blue-100">Prestasi Non-Akademik</p>
            </div>
            
            <div data-aos="fade-up" data-aos-delay="300">
                <div class="text-4xl md:text-5xl font-bold mb-2">8+</div>
                <p class="text-blue-100">Kompetisi Diikuti</p>
            </div>
            
            <div data-aos="fade-up" data-aos-delay="400">
                <div class="text-4xl md:text-5xl font-bold mb-2">95%</div>
                <p class="text-blue-100">Tingkat Kehadiran</p>
            </div>
        </div>
    </div>
</section>

<!-- Galeri Foto -->
<section id="gallery" class="py-12 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 dark:text-white">Galeri Foto</h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Momen-momen berharga yang diabadikan dalam kebersamaan Rayon Tajur 6
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-lg overflow-hidden shadow-md group relative" data-aos="zoom-in" data-aos-delay="100">
                <img src="{{ asset('image/jumsih.jpg') }}" 
                     alt="Kegiatan rayon" 
                     class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <span class="text-white text-lg font-semibold">Jumsih</span>
                </div>
            </div>
            <div class="rounded-lg overflow-hidden shadow-md group relative" data-aos="zoom-in" data-aos-delay="200">
                <img src="{{ asset('image/bukber.jpg') }}" 
                     alt="Kegiatan rayon" 
                     class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <span class="text-white text-lg font-semibold">Bukber</span>
                </div>
            </div>
            <div class="rounded-lg overflow-hidden shadow-md group relative" data-aos="zoom-in" data-aos-delay="300">
                <img src="{{ asset('image/hari batik.jpg') }}" 
                     alt="Kegiatan rayon" 
                     class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <span class="text-white text-lg font-semibold">Hari Batik</span>
                </div>
            </div>
            <div class="rounded-lg overflow-hidden shadow-md group relative" data-aos="zoom-in" data-aos-delay="400">
                <img src="{{ asset('image/rayon.jpg') }}" 
                     alt="Kegiatan rayon" 
                     class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <span class="text-white text-lg font-semibold">Foto Bersama Rayon</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-12 md:py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-700 rounded-2xl shadow-xl overflow-hidden" data-aos="fade-up">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="p-8 md:p-12" data-aos="fade-right" data-aos-delay="100">
                    <h2 class="text-3xl font-bold mb-4 text-gray-800 dark:text-white">Hubungi Kami</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 mb-6">
                        Ada pertanyaan atau ingin bergabung dengan kegiatan Rayon Tajur 6? Jangan ragu untuk menghubungi kami.
                    </p>
                    <form>
                        <div class="mb-4">
                            <input type="text" placeholder="Nama Lengkap" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="mb-4">
                            <input type="email" placeholder="Alamat Email" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="mb-4">
                            <input type="tel" placeholder="Nomor Telepon" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="mb-6">
                            <textarea placeholder="Pesan" rows="4" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-md transition duration-300">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
                <div class="hidden md:block relative" data-aos="fade-left" data-aos-delay="200">
                    <img src="{{ asset('image/Gedung Wikrama.jpg') }}" 
                         alt="Kegiatan rayon" 
                         class="absolute inset-0 h-full w-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection 