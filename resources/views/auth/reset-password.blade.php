@extends('layouts.app')

@section('title', 'Buat Password Baru — Mrintis')

@section('content')
    <section class="mx-auto flex min-h-[70vh] w-full max-w-xl items-center px-4 py-12 sm:px-6">
        <div class="w-full rounded-[28px] border border-blue-100 bg-white p-7 shadow-[0_18px_45px_rgba(18,49,78,0.08)] sm:p-9">
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#0068d8]">
                Akun Mrintis
            </p>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                Buat Password Baru
            </h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">
                Password baru minimal 8 karakter.
            </p>

            <form method="POST" action="{{ route('password.update') }}" class="mt-7 space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="text-sm font-bold text-slate-900">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}"
                           required autocomplete="email"
                           class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 px-4 text-sm outline-none transition focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100">
                    @error('email')
                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="text-sm font-bold text-slate-900">Password baru</label>
                    <input id="password" name="password" type="password" required
                           autocomplete="new-password"
                           class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 px-4 text-sm outline-none transition focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100">
                    @error('password')
                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="text-sm font-bold text-slate-900">
                        Ulangi password baru
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           autocomplete="new-password"
                           class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 px-4 text-sm outline-none transition focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100">
                </div>

                <button type="submit"
                        class="flex min-h-12 w-full items-center justify-center rounded-xl bg-[#0787f5] px-5 text-sm font-extrabold text-white transition hover:bg-[#0068d8]">
                    Simpan Password Baru
                </button>
            </form>
        </div>
    </section>
@endsection