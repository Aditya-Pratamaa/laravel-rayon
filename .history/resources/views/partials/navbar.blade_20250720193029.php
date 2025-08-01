<nav class="bg-white shadow-sm dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <a href="/" class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">TAJUR 6</span>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden sm:ml-6 sm:flex sm:items-center">
                <div class="space-x-8">
                    <a href="/" class="{{ request()->is('/') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-300' }} hover:text-blue-600 dark:hover:text-blue-400 px-3 py-2 font-medium">
                        Beranda
                    </a>
                    <a href="{{ route('profile.index') }}" class="{{ request()->is('profile*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-300' }} hover:text-blue-600 dark:hover:text-blue-400 px-3 py-2 font-medium">
                        Profil
                    </a>
                    <a href="{{ route('news.index') }}" class="{{ request()->is('news*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-300' }} hover:text-blue-600 dark:hover:text-blue-400 px-3 py-2 font-medium">
                        Berita
                    </a>
                    <a href="{{ request()->is('/') ? '#gallery' : '/#gallery' }}" class="text-gray-500 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400 px-3 py-2 font-medium scroll-link">
                        Galeri
                    </a>
                    <a href="{{ request()->is('/') ? '#contact' : '/#contact' }}" class="text-gray-500 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400 px-3 py-2 font-medium scroll-link">
                        Kontak
                    </a>
                </div>
            </div>

            <!-- Contact Button -->
            <div class="hidden sm:flex sm:items-center">
                <a href="{{ request()->is('/') ? '#contact' : '/#contact' }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium scroll-link">
                    Mulai
                </a>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                <button type="button" class="mobile-menu-button inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500" aria-expanded="false">
                    <span class="sr-only">Buka menu utama</span>
                    <!-- Icon when menu is closed -->
                    <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu, show/hide based on menu state -->
    <div class="mobile-menu hidden sm:hidden">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="/" class="{{ request()->is('/') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-300' }} block px-3 py-2 rounded-md text-base font-medium hover:text-gray-900 hover:bg-gray-50 dark:hover:text-white dark:hover:bg-gray-700">Beranda</a>
            <a href="{{ route('profile.index') }}" class="{{ request()->is('profile*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-300' }} block px-3 py-2 rounded-md text-base font-medium hover:text-gray-900 hover:bg-gray-50 dark:hover:text-white dark:hover:bg-gray-700">Profil</a>
            <a href="{{ route('news.index') }}" class="{{ request()->is('news*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-300' }} block px-3 py-2 rounded-md text-base font-medium hover:text-gray-900 hover:bg-gray-50 dark:hover:text-white dark:hover:bg-gray-700">Berita</a>
            <a href="{{ request()->is('/') ? '#gallery' : '/#gallery' }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-700 scroll-link">Galeri</a>
            <a href="{{ request()->is('/') ? '#contact' : '/#contact' }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-700 scroll-link">Kontak</a>
            <a href="{{ request()->is('/') ? '#contact' : '/#contact' }}" class="block px-3 py-2 mt-4 rounded-md text-base font-medium bg-blue-600 text-white hover:bg-blue-700 scroll-link">Mulai</a>
        </div>
    </div>
</nav>

<script>
    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const button = document.querySelector('.mobile-menu-button');
        const menu = document.querySelector('.mobile-menu');
        
        button.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('.scroll-link').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                // Only apply smooth scroll if we're on the home page
                if (window.location.pathname === '/' || window.location.pathname === '') {
                    const targetId = this.getAttribute('href').split('#')[1];
                    const targetElement = document.getElementById(targetId);
                    
                    if (targetElement) {
                        e.preventDefault();
                        window.scrollTo({
                            top: targetElement.offsetTop - 80, // Offset for navbar height
                            behavior: 'smooth'
                        });
                        
                        // Close mobile menu if open
                        if (!menu.classList.contains('hidden')) {
                            menu.classList.add('hidden');
                        }
                    }
                }
            });
        });
    });
</script> 