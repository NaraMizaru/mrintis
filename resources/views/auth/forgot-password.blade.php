@extends('layouts.app')

@section('title', 'Lupa Password — Mrintis')

@section('content')
    <section class="mx-auto flex min-h-[70vh] w-full max-w-xl items-center px-4 py-12 sm:px-6">
        <div class="w-full rounded-[28px] border border-blue-100 bg-white p-7 shadow-[0_18px_45px_rgba(18,49,78,0.08)] sm:p-9">
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#0068d8]">
                Akun Mrintis
            </p>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                Lupa Password?
            </h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">
                Masukkan email yang terdaftar. Kami akan mengirim link untuk membuat password baru.
            </p>

            @if (session('status'))
                <p class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">
                    {{ session('status') }}
                </p>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="email" class="text-sm font-bold text-slate-900">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                           required autofocus autocomplete="email"
                           placeholder="nama@email.com"
                           class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 px-4 text-sm outline-none transition focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100">
                    @error('email')
                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="flex min-h-12 w-full items-center justify-center rounded-xl bg-[#0787f5] px-5 text-sm font-extrabold text-white transition hover:bg-[#0068d8]">
                    Kirim Link Reset Password
                </button>
            </form>

            <a href="{{ route('login') }}"
               class="mt-6 inline-flex text-sm font-bold text-[#0068d8] hover:underline">
                ← Kembali ke Login
            </a>
        </div>
    </section>
@endsection