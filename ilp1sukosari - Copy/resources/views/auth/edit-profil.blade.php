<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit Profil - Posyandu</title>
</head>
<body class="bg-[#F4F7F9] min-h-screen font-sans">
    
    <div class="max-w-4xl mx-auto py-12 px-4">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Pengaturan Profil</h1>
            <p class="text-gray-500">Kelola informasi profil Anda untuk mengamankan akun.</p>
        </div>

        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col md:flex-row">
                
                <div class="w-full md:w-1/3 bg-gray-50 p-8 border-r border-gray-100 flex flex-col items-center justify-start">
                    <div class="relative group">
                        <div class="w-32 h-32 bg-[#2D6A8E] rounded-full flex items-center justify-center text-white text-4xl font-bold shadow-lg border-4 border-white overflow-hidden" id="profile-container">
                            {{-- LOGIKA PEMANGGILAN FOTO --}}
                            @if(isset($user->foto) && $user->foto)
                                <img src="{{ asset('storage/' . $user->foto) }}" id="preview-foto" class="w-full h-full object-cover">
                            @else
                                <span id="initial-name">{{ strtoupper(substr($user->username ?? session('username') ?? 'U', 0, 1)) }}</span>
                                <img id="preview-foto" class="w-full h-full object-cover hidden">
                            @endif
                        </div>
                        
                        <label for="input-foto" class="absolute bottom-0 right-0 bg-white p-2 rounded-full shadow-md border border-gray-200 cursor-pointer hover:bg-gray-100 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{-- Input file harus memiliki name="foto" agar terbaca di Controller --}}
                            <input type="file" name="foto" id="input-foto" class="hidden" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(this)">
                        </label>
                    </div>

                    <div class="mt-4 text-center">
                        <p class="text-sm font-semibold text-gray-700">{{ $user->username ?? session('username') }}</p>
                        <p class="text-xs text-gray-400 capitalize">{{ session('role') }}</p>
                    </div>
                    
                    <div class="mt-8 text-[10px] text-gray-400 text-center leading-relaxed">
                        <p>Besar file: maks 2MB. Ekstensi: .JPG .JPEG .PNG</p>
                    </div>
                </div>

                <div class="w-full md:w-2/3 p-8">
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 text-red-700 text-sm rounded-lg border border-red-200">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 items-center">
                            <label class="text-sm font-medium text-gray-600">Username</label>
                            <div class="md:col-span-2">
                                <input type="text" name="username" value="{{ $user->username ?? session('username') }}" 
                                    class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D6A8E] focus:border-[#2D6A8E] outline-none" required>
                            </div>
                        </div>

                        <hr class="border-gray-100">

                        <div class="grid grid-cols-1 md:grid-cols-3 items-start">
                            <label class="text-sm font-medium text-gray-600 pt-2">Password Baru</label>
                            <div class="md:col-span-2">
                                <input type="password" name="password" placeholder="Kosongkan jika tidak ganti"
                                    class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D6A8E] focus:border-[#2D6A8E] outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 items-center">
                            <label class="text-sm font-medium text-gray-600">Konfirmasi Password</label>
                            <div class="md:col-span-2">
                                <input type="password" name="password_confirmation" 
                                    class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D6A8E] focus:border-[#2D6A8E] outline-none">
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-gray-100 flex justify-end gap-4">
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">
                            Batal
                        </a>
                        <button type="submit" class="bg-[#2D6A8E] text-white px-8 py-2.5 rounded-lg font-semibold hover:bg-[#1e4a64] shadow-md transition-all active:scale-95">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form> <div class="mt-6 text-center text-gray-400 text-xs">
            &copy; 2024 Sistem Informasi Posyandu. Hak Cipta Dilindungi.
        </div>
    </div>

    <script>
        function previewImage(input) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                const preview = document.getElementById('preview-foto');
                const initial = document.getElementById('initial-name');

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (initial) initial.style.display = 'none';
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>