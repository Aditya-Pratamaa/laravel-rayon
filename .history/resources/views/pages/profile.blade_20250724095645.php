@extends('layouts.main')

@section('title', 'Profil Siswa')

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Profil Siswa</h1>
            <p class="text-lg md:text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
                Mengenal anggota Rayon Tajur 6 dengan berbagai bakat dan prestasi
            </p>
        </div>
    </div>
    
    <!-- Wave Shape Divider -->
    <div class="relative h-16 md:h-24">
        <svg class="absolute bottom-0 w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#F9FAFB" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</div>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Filter Section -->
        <div class="mb-10">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Filter Profil</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Role Filter -->
                    {{-- <div>
                        <label for="role-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Peran</label>
                        <select id="role-filter" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Peran</option>
                            @foreach($roles as $role)
                                <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                    </div> --}}
                    
                    <!-- Department Filter -->
                    <div>
                        <label for="department-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jurusan</label>
                        <select id="department-filter" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Jurusan</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->name }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Grade Filter -->
                    <div>
                        <label for="grade-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kelas</label>
                        <select id="grade-filter" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Kelas</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade->name }}">{{ $grade->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="mt-6 flex items-center justify-between">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Menampilkan <span id="profile-count" class="font-semibold">{{ $students->count() }}</span> profil
                    </p>
                    <button id="reset-filters" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 rounded-md text-gray-700 dark:text-gray-300 text-sm font-medium transition-colors duration-300">
                        Reset Filter
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Profiles Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="profiles-container">
            @foreach($students as $student)
            <div class="profile-card bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden transition-all duration-300 hover:shadow-lg" 
                 data-role="{{ $student->role }}" 
                 data-department="{{ $student->department->name }}" 
                 data-grade="{{ $student->grade->name }}">
                <div class="h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                    @if($student->image)
                        <img src="{{ asset('storage/' . $student->image) }}" alt="{{ $student->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="flex flex-col items-center justify-center text-gray-400 dark:text-gray-500">
                            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <p class="mt-2">Tidak ada foto</p>
                        </div>
                    @endif
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">{{ $student->name }}</h3>
                    
                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mb-4">
                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded-full text-xs">{{ $student->role }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ $student->department->name }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ $student->grade->name }}</span>
                    </div>
                    
                    {{-- <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2">
                        {{ $student->bio ?? 'Tidak ada bio tersedia.' }}
                    </p> --}}
                    
                    <a href="{{ route('profile.show', $student->id) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                        Lihat Profil
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- No Results -->
        <div id="no-results" class="hidden py-16 text-center">
            <div class="max-w-md mx-auto">
                <div class="mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-24 w-24 text-gray-400 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Tidak ada profil yang ditemukan</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">
                    Tidak ada profil yang sesuai dengan filter yang dipilih. Coba ubah filter atau reset filter untuk melihat semua profil.
                </p>
                <button id="try-different-filters" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-medium transition-colors duration-300">
                    Coba Filter Lain
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleFilter = document.getElementById('role-filter');
        const departmentFilter = document.getElementById('department-filter');
        const gradeFilter = document.getElementById('grade-filter');
        const resetButton = document.getElementById('reset-filters');
        const tryDifferentButton = document.getElementById('try-different-filters');
        const profileCards = document.querySelectorAll('.profile-card');
        const profilesContainer = document.getElementById('profiles-container');
        const noResults = document.getElementById('no-results');
        const profileCount = document.getElementById('profile-count');
        
        // Function to filter profiles
        function filterProfiles() {
            const selectedRole = roleFilter.value;
            const selectedDepartment = departmentFilter.value;
            const selectedGrade = gradeFilter.value;
            
            let visibleCount = 0;
            
            profileCards.forEach(card => {
                const cardRole = card.dataset.role;
                const cardDepartment = card.dataset.department;
                const cardGrade = card.dataset.grade;
                
                const roleMatch = !selectedRole || cardRole === selectedRole;
                const departmentMatch = !selectedDepartment || cardDepartment === selectedDepartment;
                const gradeMatch = !selectedGrade || cardGrade === selectedGrade;
                
                if (roleMatch && departmentMatch && gradeMatch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });
            
            // Update count
            profileCount.textContent = visibleCount;
            
            // Show/hide no results message
            if (visibleCount === 0) {
                profilesContainer.classList.add('hidden');
                noResults.classList.remove('hidden');
            } else {
                profilesContainer.classList.remove('hidden');
                noResults.classList.add('hidden');
            }
        }
        
        // Event listeners
        roleFilter.addEventListener('change', filterProfiles);
        departmentFilter.addEventListener('change', filterProfiles);
        gradeFilter.addEventListener('change', filterProfiles);
        
        // Reset filters
        resetButton.addEventListener('click', function() {
            roleFilter.value = '';
            departmentFilter.value = '';
            gradeFilter.value = '';
            filterProfiles();
        });
        
        // Try different filters
        tryDifferentButton.addEventListener('click', function() {
            resetButton.click();
        });
    });
</script>
@endsection 