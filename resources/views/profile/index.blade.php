@extends('layouts.app')
@section('title', 'Profil — Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[820px] px-4 py-10 sm:px-6">
    <div class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.06)] sm:p-8">
        <div class="flex items-center gap-4">
            <span class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-full bg-slate-800 text-xl font-bold text-white">
                @if (!empty($user->foto))
                    <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto profil {{ $user->nama }}" class="h-full w-full object-cover">
                @else
                    {{ mb_strtoupper(mb_substr($user->nama, 0, 1)) }}
                @endif
            </span>
            <div class="min-w-0">
                <h1 class="truncate text-2xl font-extrabold text-slate-900">{{ $user->nama }}</h1>
                <p class="truncate text-sm text-slate-500">{{ $user->email }}</p>
            </div>
        </div>

        @if (session('status'))
            <p class="mt-6 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('status') }}</p>
        @endif

        <form class="mt-7" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-900" for="name">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->nama) }}" required
                           class="mt-2 h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                    @error('name') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-900" for="phone">Nomor telepon</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->telepon) }}" placeholder="08xxxxxxxxxx"
                           class="mt-2 h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                    @error('phone') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-5">
                <label class="text-sm font-semibold text-slate-900" for="address">Alamat</label>
                <textarea id="address" name="address" rows="3" placeholder="Tulis alamat lengkap"
                          class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">{{ old('address', $user->alamat) }}</textarea>
                @error('address') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mt-5">
                <label class="text-sm font-semibold text-slate-900" for="photo">Foto profil</label>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
                       class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#0787f5] file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-[#0068d8]">
                <p class="mt-2 text-xs text-slate-400">Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                @error('photo') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="mt-7 inline-flex min-h-11 items-center rounded-xl bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                Simpan Profil
            </button>
        </form>

        <div class="mt-9 border-t border-slate-100 pt-7">
            <h2 class="text-lg font-extrabold text-slate-900">Ganti Password</h2>

            @if (session('password_status'))
                <p class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('password_status') }}</p>
            @endif

            <form class="mt-5 grid gap-5 sm:grid-cols-3" method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PATCH')

                <div>
                    <label class="text-sm font-semibold text-slate-900" for="current_password">Password lama</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                           class="mt-2 h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                    @error('current_password') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-900" for="password">Password baru</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="mt-2 h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                    @error('password') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-900" for="password_confirmation">Ulangi password baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="mt-2 h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                </div>

                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-slate-900 px-5 text-sm font-bold text-white transition hover:bg-slate-800 sm:col-span-3 sm:justify-self-start">
                    Ganti Password
                </button>
            </form>
        </div>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-6">
            <a href="{{ route('marketplace') }}" class="inline-flex min-h-10 items-center rounded-lg bg-blue-50 px-4 text-sm font-bold text-[#0068d8] hover:bg-blue-100">Kembali</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="inline-flex min-h-10 items-center rounded-lg bg-red-50 px-4 text-sm font-bold text-red-600 hover:bg-red-100">Logout</button>
            </form>
        </div>
    </div>
</section>
@endsection