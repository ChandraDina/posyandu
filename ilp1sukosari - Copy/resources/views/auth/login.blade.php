<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Posyandu ILP 1</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { 
            background-color: #FCE4EC; 
        }
    </style>
</head>
<body class="flex flex-col min-h-screen font-sans text-sm text-gray-700">
    
    <div class="bg-gray-100 p-2 text-gray-400 pl-6 shadow-inner">Login</div>

    <div class="flex-grow flex items-center justify-center p-4">
        <div class="w-full max-w-[450px] bg-white rounded-lg shadow-2xl overflow-hidden">
            
            <div class="bg-[#F48FB1] p-6 flex items-center justify-between text-white shadow-md">
                <div class="flex-shrink-0">
                    <img src="{{ asset('logo-dinas.png') }}" alt="Logo Dinas" class="w-12 h-12 object-contain">
                </div>

                <div class="text-center font-bold text-lg leading-tight px-2">
                    Masuk Sistem Posyandu<br>
                    <span class="text-sm font-semibold opacity-90">ILP 1 Sukosari Kota Madiun</span>
                </div>

                <div class="flex-shrink-0">
                    <img src="{{ asset('logo-posy.png') }}" alt="Logo Posyandu" class="w-12 h-12 object-contain">
                </div>
            </div>

            <div class="p-8">
                {{-- Pesan Error dari Session --}}
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 text-xs text-center font-semibold">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Pesan Error Validasi --}}
                @if($errors->any())
                    <div class="bg-orange-100 border border-orange-400 text-orange-700 px-4 py-2 rounded mb-4 text-xs">
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.proses') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4 text-left">
                        <label class="block font-bold mb-1 ml-1 text-gray-600 uppercase text-[10px] tracking-wider">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" required 
                               placeholder="Masukkan username" 
                               class="w-full border-2 border-gray-100 p-2.5 rounded-lg italic focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-all bg-gray-50">
                    </div>

                    <div class="mb-6 text-left">
                        <label class="block font-bold mb-1 ml-1 text-gray-600 uppercase text-[10px] tracking-wider">Kata Sandi</label>
                        <input type="password" name="password" required 
                               placeholder="Masukkan kata sandi" 
                               class="w-full border-2 border-gray-100 p-2.5 rounded-lg italic focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-all bg-gray-50">
                    </div>

                    <div class="flex justify-center mt-2">
                        <button type="submit" class="bg-[#F48FB1] text-white py-3 px-12 rounded-full font-bold shadow-lg hover:bg-blue-400 hover:shadow-blue-200 active:scale-95 transition-all duration-200 uppercase tracking-widest">
                            Login
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="bg-gray-50 p-4 text-center border-t border-gray-100">
                <p class="text-[10px] text-gray-400 uppercase tracking-widest">© 2026 Posyandu ILP 1 Sukosari</p>
            </div>
        </div>
    </div>
</body>
</html>