@extends('layouts.main')

@section('title', 'Profile')

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Our Profiles</h1>
            <p class="text-lg md:text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
                Meet our amazing students and teachers who make our community special. Each profile represents a unique individual with their own talents and aspirations.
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
    <!-- Filter Section -->
    <div class="mb-10 bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-blue-700 py-4 px-6">
            <h2 class="text-2xl font-bold text-white flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Filter Profiles
            </h2>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="filter-group">
                    <label for="role" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Role
                    </label>
                    <div class="relative">
                        <select id="role" class="block w-full pl-3 pr-10 py-3 text-base rounded-lg border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white appearance-none">
                            <option value="">All Roles</option>
                            @foreach($roles as $role)
                                <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700 dark:text-gray-300">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="filter-group">
                    <label for="department" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Department
                    </label>
                    <div class="relative">
                        <select id="department" class="block w-full pl-3 pr-10 py-3 text-base rounded-lg border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white appearance-none">
                            <option value="">All Departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700 dark:text-gray-300">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="filter-group">
                    <label for="grade" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998a12.078 12.078 0 01.665-6.479L12 14z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998a12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                        </svg>
                        Grade
                    </label>
                    <div class="relative">
                        <select id="grade" class="block w-full pl-3 pr-10 py-3 text-base rounded-lg border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white appearance-none">
                            <option value="">All Grades</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700 dark:text-gray-300">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button id="reset-filters" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white dark:border-gray-600 dark:hover:bg-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Reset Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Profile Count -->
    <div class="mb-6 text-gray-600 dark:text-gray-300 text-sm font-medium">
        <span id="profile-count">{{ count($students) }}</span> profiles found
    </div>

    <!-- Profile Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="profile-cards">
        @forelse ($students as $student)
            <div class="profile-card bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-1" 
                 data-role="{{ $student->role }}" 
                 data-department="{{ $student->department_id }}" 
                 data-grade="{{ $student->grade_id }}">
                <div class="relative">
                    @if($student->image)
                        <img src="{{ asset('storage/' . $student->image) }}" alt="{{ $student->name }}" class="w-full h-64 object-cover object-center">
                    @else
                        <div class="w-full h-64 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                            <span class="text-6xl text-white font-bold">{{ substr($student->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="absolute top-0 right-0 bg-blue-600 text-white px-3 py-1 m-2 rounded-full text-xs font-semibold">
                        {{ $student->role }}
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">{{ $student->name }}</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">NIS: {{ $student->nis }}</p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 px-2 py-1 rounded-md text-xs">
                            {{ $student->department->name ?? 'No Department' }}
                        </span>
                        <span class="bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 px-2 py-1 rounded-md text-xs">
                            {{ $student->grade->name ?? 'No Grade' }}
                        </span>
                        <span class="bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200 px-2 py-1 rounded-md text-xs">
                            {{ $student->gender }}
                        </span>
                    </div>
                    
                    <a href="{{ route('profile.show', $student->id) }}" class="block text-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-300">
                        View Profile
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No profiles found</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No student or teacher profiles are available at the moment.</p>
            </div>
        @endforelse
    </div>

    <!-- No Results Animation -->
    <div id="no-results" class="hidden">
        <div class="flex flex-col items-center justify-center py-16">
            <div class="w-full max-w-md text-center">
                <!-- Fallback to SVG animation instead of Lottie -->
                <div class="mx-auto w-40 h-40 mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" class="animate-bounce text-blue-500">
                        <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="8" fill="none" />
                        <path d="M 30,50 L 45,65 L 70,35" stroke="#ffffff" stroke-width="8" fill="none" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-blue-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="text-center mt-8">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">No Matching Profiles Found</h3>
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-6">We couldn't find any profiles matching your filter criteria.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button id="try-different-filters" class="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        Try Different Filters
                    </button>
                    <button id="show-all-profiles" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white dark:border-gray-600 dark:hover:bg-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        Show All Profiles
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('role');
        const departmentSelect = document.getElementById('department');
        const gradeSelect = document.getElementById('grade');
        const cards = document.querySelectorAll('.profile-card');
        const profileCount = document.getElementById('profile-count');
        const resetButton = document.getElementById('reset-filters');
        const noResults = document.getElementById('no-results');
        const profileCards = document.getElementById('profile-cards');
        const tryDifferentFiltersBtn = document.getElementById('try-different-filters');
        const showAllProfilesBtn = document.getElementById('show-all-profiles');
        
        function filterCards() {
            const selectedRole = roleSelect.value;
            const selectedDept = departmentSelect.value;
            const selectedGrade = gradeSelect.value;
            
            let visibleCount = 0;
            
            cards.forEach(card => {
                const roleMatch = !selectedRole || card.dataset.role === selectedRole;
                const deptMatch = !selectedDept || card.dataset.department === selectedDept;
                const gradeMatch = !selectedGrade || card.dataset.grade === selectedGrade;
                
                if (roleMatch && deptMatch && gradeMatch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });
            
            // Update profile count
            profileCount.textContent = visibleCount;
            
            // Show/hide no results animation
            if (visibleCount === 0) {
                profileCards.classList.add('hidden');
                noResults.classList.remove('hidden');
                
                // Add animated entrance
                noResults.classList.add('animate-fade-in');
            } else {
                profileCards.classList.remove('hidden');
                noResults.classList.add('hidden');
                noResults.classList.remove('animate-fade-in');
            }
        }
        
        roleSelect.addEventListener('change', filterCards);
        departmentSelect.addEventListener('change', filterCards);
        gradeSelect.addEventListener('change', filterCards);
        
        // Reset filters
        function resetFilters() {
            roleSelect.value = '';
            departmentSelect.value = '';
            gradeSelect.value = '';
            filterCards();
        }
        
        resetButton.addEventListener('click', resetFilters);
        showAllProfilesBtn.addEventListener('click', resetFilters);
        
        // Try different filters
        tryDifferentFiltersBtn.addEventListener('click', function() {
            noResults.classList.add('hidden');
            profileCards.classList.remove('hidden');
        });
    });
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.5s ease-out forwards;
    }
</style>
@endsection 