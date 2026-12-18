<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Controller halaman publik.
 *
 * Tugasnya hanya memilih tampilan Blade yang akan dibuka.
 * Data produk, login, dan perhitungan ide ditangani controller lain
 * supaya setiap file punya satu tanggung jawab yang jelas.
 */
class PageController extends Controller
{
    /**
     * Menampilkan landing page sesuai frame "Dasboard" di Figma.
     */
    public function home(): View
    {
        return view('pages.home');
    }

    /**
     * Menampilkan halaman Tentang dari isi footer yang diberikan tim.
     */
    public function about(): View
    {
        return view('pages.about');
    }
}
