{{--
    Form Cek Ide Usaha.
    Field, panel kanan, dan catatan kuning mengikuti desain Figma.
    Form dikirim ke IdeaCheckController@store untuk dinilai dan disimpan.
--}}
@extends('layouts.app')

@section('title', 'Cek Ide Usaha — Mrintis')

@section('content')
    <section class="page-container page-section">
        <a class="back-link" href="{{ route('dashboard') }}">← Kembali ke dashboard</a>

        <div class="feature-hero">
            <div>
                <p class="eyebrow eyebrow-light">Fitur Mrintis</p>
                <h1>Cek Ide Usaha</h1>
                <p>Nilai idemu berdasarkan modal, keahlian, dan lokasi.<br>Cari tahu apa yang perlu diuji sebelum mulai.</p>
            </div>
            <div class="idea-bulb" aria-hidden="true"><span>💡</span></div>
        </div>

        <div class="idea-layout">
            <form class="form-card" method="POST" action="{{ route('idea.store') }}">
                @csrf
                <h2>Ceritakan ide usahamu</h2>
                <p class="muted">Isi empat informasi berikut untuk membantu menilai idemu.</p>

                <label for="idea">Ide usaha</label>
                <textarea id="idea" name="idea" rows="3" required
                          placeholder="Contoh: Jual camilan rumahan lewat pesanan online">{{ old('idea') }}</textarea>
                @error('idea') <p class="field-error">{{ $message }}</p> @enderror

                <div class="form-two">
                    <div>
                        <label for="capital_range">Perkiraan modal awal</label>
                        <select id="capital_range" name="capital_range" required>
                            <option value="">Pilih kisaran modal</option>
                            <option value="di_bawah_1_juta" @selected(old('capital_range') === 'di_bawah_1_juta')>Di bawah Rp1 juta</option>
                            <option value="1_5_juta" @selected(old('capital_range') === '1_5_juta')>Rp1–5 juta</option>
                            <option value="5_20_juta" @selected(old('capital_range') === '5_20_juta')>Rp5–20 juta</option>
                            <option value="di_atas_20_juta" @selected(old('capital_range') === 'di_atas_20_juta')>Di atas Rp20 juta</option>
                        </select>
                        @error('capital_range') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="location">Lokasi usaha</label>
                        <input id="location" name="location" type="text" value="{{ old('location') }}"
                               placeholder="Contoh: Sukabumi" required>
                        @error('location') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <label for="skills">Keahlian atau pengalaman</label>
                <input id="skills" name="skills" type="text" value="{{ old('skills') }}"
                       placeholder="Contoh: Membuat kue dan menjual lewat WhatsApp" required>
                @error('skills') <p class="field-error">{{ $message }}</p> @enderror

                <button class="btn btn-blue btn-large" type="submit">Cek ide usaha <span aria-hidden="true">→</span></button>
            </form>

            <aside>
                <div class="side-card">
                    <span class="feature-icon icon-yellow" aria-hidden="true">💡</span>
                    <h2>Apa yang akan kamu dapat?</h2>
                    <p class="muted">Gunakan hasil cek untuk menentukan apa yang perlu kamu siapkan.</p>
                    <ol class="benefit-list">
                        <li><b>01</b><span><strong>Kecocokan ide</strong><small>Seberapa sesuai ide dengan kondisi dan keahlianmu.</small></span></li>
                        <li><b>02</b><span><strong>Modal dan risiko</strong><small>Perkiraan biaya awal dan risiko yang perlu diantisipasi.</small></span></li>
                        <li><b>03</b><span><strong>Langkah awal</strong><small>Cara sederhana untuk menguji minat calon pembeli.</small></span></li>
                    </ol>
                </div>
                <div class="tip-card">
                    <span aria-hidden="true">✦</span>
                    <p><strong>Mulai dari yang spesifik</strong><br>Sebutkan apa yang ingin kamu jual dan siapa calon pembelinya.</p>
                </div>
            </aside>
        </div>
    </section>
@endsection
