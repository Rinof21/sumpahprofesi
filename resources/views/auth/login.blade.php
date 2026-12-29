@extends('layouts.app')

@section('title', 'Masuk Sistem')

@section('content')
<div class="min-h-[75vh] flex flex-col justify-center py-8 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="inline-flex p-3 rounded-2xl bg-[#4e73df] text-white font-black text-2xl shadow mb-2">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <h2 class="text-2xl font-black text-gray-900 tracking-tight">Sumpah Profesi</h2>
        <p class="mt-1 text-xs font-semibold text-gray-500">Silakan masuk menggunakan akun Anda</p>
    </div>

    <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-md">
        <!-- SB Admin 2 Card -->
        <div class="bg-white py-8 px-6 shadow-md rounded-xl border border-gray-200 sm:px-10">
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Alamat Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" 
                        class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-xs text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#4e73df] focus:bg-white transition-all"
                        placeholder="nama@domain.ac.id">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kata Sandi</label>
                    <input id="password" name="password" type="password" required 
                        class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-xs text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#4e73df] focus:bg-white transition-all"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#4e73df] focus:ring-[#4e73df]">
                        <span class="ml-2 font-semibold">Ingat Saya</span>
                    </label>
                </div>

                <div>
                    <button type="submit" class="w-full py-2.5 px-4 bg-[#4e73df] hover:bg-[#2e59d9] text-white font-extrabold text-xs rounded-lg shadow-sm transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-sign-in-alt"></i> Masuk Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
