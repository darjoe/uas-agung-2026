<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $school->nama ?? 'Sekolah Dasar' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <h1 class="text-3xl font-bold text-center">{{ $school->nama ?? 'Sekolah Dasar' }}</h1>
            <p class="text-center mt-2 text-blue-100">NIS: {{ $school->nis ?? '-' }}</p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- School Information -->
        <section class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Data Dasar Sekolah</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 font-semibold">Nama Sekolah:</p>
                    <p class="text-gray-800">{{ $school->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-semibold">Nomor Induk Sekolah:</p>
                    <p class="text-gray-800">{{ $school->nis ?? '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-gray-600 font-semibold">Alamat:</p>
                    <p class="text-gray-800">{{ $school->alamat ?? '-' }}</p>
                </div>
            </div>
        </section>

        <!-- Student Dashboard -->
        <section class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Jumlah Siswa per Kelas</h2>
            
            <!-- Stats Overview -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
                @foreach($classrooms as $classroom)
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg p-4 shadow-md hover:shadow-lg transition-shadow">
                    <div class="text-center">
                        <p class="text-sm font-semibold opacity-90">{{ $classroom->nama_kelas }}</p>
                        <p class="text-3xl font-bold mt-2">{{ $classroom->students_count }}</p>
                        <p class="text-xs opacity-75 mt-1">Siswa</p>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Chart/Table View -->
            <div class="overflow-x-auto">
                <table class="w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">Nama Kelas</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">Jenjang</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700 border">Jumlah Siswa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classrooms as $classroom)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 border">{{ $classroom->nama_kelas }}</td>
                            <td class="px-4 py-3 border">Kelas {{ $classroom->jenjang_kelas }}</td>
                            <td class="px-4 py-3 border text-center">
                                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-blue-100 text-blue-600 font-bold">
                                    {{ $classroom->students_count }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-gray-500 border">
                                Belum ada data kelas
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-100 font-semibold">
                            <td colspan="2" class="px-4 py-3 border">Total Seluruh Siswa</td>
                            <td class="px-4 py-3 border text-center">
                                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 text-green-600 font-bold">
                                    {{ $classrooms->sum('students_count') }}
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <!-- Admin Link -->
        <div class="mt-8 text-center">
            <a href="/admin" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Login Admin
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-6 text-center">
            <p>&copy; {{ date('Y') }} {{ $school->nama ?? 'Sekolah Dasar' }}. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
