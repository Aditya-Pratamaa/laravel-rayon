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
    <div class="mb-10 bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-white">Filter Profiles</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Role</label>
                <select id="role" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">All Roles</option>
                    <option value="Siswa">Student</option>
                    <option value="Guru">Teacher</option>
                </select>
            </div>
            <div>
                <label for="department" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department</label>
                <select id="department" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">All Departments</option>
                    <!-- Will be populated with JS -->
                </select>
            </div>
            <div>
                <label for="grade" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Grade</label>
                <select id="grade" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">All Grades</option>
                    <!-- Will be populated with JS -->
                </select>
            </div>
        </div>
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
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get unique departments and grades for filters
        const cards = document.querySelectorAll('.profile-card');
        const departments = new Set();
        const grades = new Set();
        const departmentSelect = document.getElementById('department');
        const gradeSelect = document.getElementById('grade');
        
        cards.forEach(card => {
            departments.add(card.dataset.department);
            grades.add(card.dataset.grade);
        });
        
        // Populate department filter
        departments.forEach(dept => {
            if (dept) {
                const option = document.createElement('option');
                option.value = dept;
                option.textContent = `Department ${dept}`;
                departmentSelect.appendChild(option);
            }
        });
        
        // Populate grade filter
        grades.forEach(grade => {
            if (grade) {
                const option = document.createElement('option');
                option.value = grade;
                option.textContent = `Grade ${grade}`;
                gradeSelect.appendChild(option);
            }
        });
        
        // Filter functionality
        const roleSelect = document.getElementById('role');
        
        function filterCards() {
            const selectedRole = roleSelect.value;
            const selectedDept = departmentSelect.value;
            const selectedGrade = gradeSelect.value;
            
            cards.forEach(card => {
                const roleMatch = !selectedRole || card.dataset.role === selectedRole;
                const deptMatch = !selectedDept || card.dataset.department === selectedDept;
                const gradeMatch = !selectedGrade || card.dataset.grade === selectedGrade;
                
                if (roleMatch && deptMatch && gradeMatch) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }
        
        roleSelect.addEventListener('change', filterCards);
        departmentSelect.addEventListener('change', filterCards);
        gradeSelect.addEventListener('change', filterCards);
    });
</script>
@endsection 