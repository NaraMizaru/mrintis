{{-- Halaman daftar mengikuti desain Figma MacBook Pro 16" - 4. --}}
@extends('layouts.auth')

@section('title', 'Daftar — Mrintis')

@section('content')
    <section class="mx-auto grid min-h-screen w-full max-w-[1440px] gap-8 px-4 py-4 sm:px-6 lg:grid-cols-[42%_58%] lg:gap-0 lg:px-8 lg:py-8">
        {{-- Panel biru kiri --}}
        <div class="relative flex min-h-[520px] flex-col overflow-hidden rounded-[28px] bg-gradient-to-b from-[#0787f5] via-[#2499f7] to-[#b9dcff] px-7 py-7 text-white sm:px-10 sm:py-9 lg:min-h-[calc(100vh-64px)] lg:px-12 lg:py-10">
            <div>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-white/25 px-4 py-2 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/35">
                    <span aria-hidden="true">‹</span> Back
                </a>

                <h1 class="mt-9 max-w-[430px] text-[44px] font-extrabold leading-[1.08] tracking-[-0.03em] sm:text-[56px] lg:text-[64px]">
                    Yuk, Mulai<br>
                    Perjalananmu!
                </h1>

                <p class="mt-6 max-w-[430px] text-[15px] leading-6 text-white/90">
                    Buat akun untuk belanja dari usaha lokal atau mengecek ide bisnis pertamamu
                    sebelum keluar modal. Mulai, kelola, lalu jualan bersama Mrintis.
                </p>
            </div>

            {{-- Tiga langkah memulai usaha bersama Mrintis. --}}
            <div class="relative z-10 mt-auto grid grid-cols-3 gap-3 pt-10">
                <div class="rounded-2xl bg-white p-4 shadow-[0_12px_28px_rgba(0,80,150,0.14)]">
                    <p class="text-xs font-extrabold text-[#0068d8]">01</p>
                    <h3 class="mt-5 text-sm font-extrabold leading-5 text-slate-900">
                        Register Your Account
                    </h3>
                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Buat akun Mrintis dalam beberapa menit.
                    </p>
                </div>

                <div class="rounded-2xl bg-white/20 p-4 backdrop-blur-sm">
                    <p class="text-xs font-extrabold text-white/80">02</p>
                    <h3 class="mt-5 text-sm font-extrabold leading-5 text-white">
                        Build Your Business
                    </h3>
                    <p class="mt-2 text-xs leading-5 text-white/80">
                        Cek ide, susun rencana, dan urus legalitas usaha.
                    </p>
                </div>

                <div class="rounded-2xl bg-white/20 p-4 backdrop-blur-sm">
                    <p class="text-xs font-extrabold text-white/80">03</p>
                    <h3 class="mt-5 text-sm font-extrabold leading-5 text-white">
                        Start Selling
                    </h3>
                    <p class="mt-2 text-xs leading-5 text-white/80">
                        Kelola toko dan jual produkmu di Marketplace.
                    </p>
                </div>
            </div>
        </div>

        {{-- Form daftar kanan --}}
        <div class="flex items-center justify-center px-2 py-8 sm:px-8 lg:px-16">
            <div class="w-full max-w-[430px]">
                <h2 class="text-[34px] font-extrabold tracking-[-0.02em] text-slate-900">Join Us</h2>

                <form class="mt-9" method="POST" action="{{ route('register.store') }}" novalidate>
                    @csrf

                    <div>
                        <label class="text-sm font-semibold text-slate-900" for="name">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}"
                               placeholder="Use your valid name" autocomplete="name" required
                               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-[15px] text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                        @error('name')
                            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <label class="text-sm font-semibold text-slate-900" for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               placeholder="Example@email.com" autocomplete="email" required
                               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-[15px] text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                        @error('email')
                            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <label class="text-sm font-semibold text-slate-900" for="password">Password</label>
                        <div class="relative mt-2">
                            <input id="password" name="password" type="password"
                                   placeholder="At least 8 characters" autocomplete="new-password" required
                                   class="h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 pr-12 text-[15px] text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">

                            <button type="button" data-toggle-password="password"
                                    class="absolute inset-y-0 right-2 flex w-10 items-center justify-center text-slate-500 transition hover:text-[#0068d8]"
                                    aria-label="Tampilkan password">
                                {{-- Simbol mata terbuka --}}
                                <svg data-eye-open xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.8" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>

                                {{-- Simbol mata dicoret, awalnya disembunyikan --}}
                                <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.8" stroke="currentColor" class="hidden h-5 w-5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>

                        @error('password')
                            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="mt-8 h-12 w-full rounded-xl bg-slate-900 text-[15px] font-bold text-white transition hover:bg-slate-800">
                        Regist
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-slate-600">
                    Already have an account?
                    <a class="font-bold text-[#0068d8] hover:underline" href="{{ route('login') }}">Sign in</a>
                </p>
            </div>
        </div>
    </section>
@endsection