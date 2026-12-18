<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller dashboard setelah login.
 *
 * Dashboard mengikuti frame "Dasboard after login" di Figma.
 * Kartu fitur yang desain halamannya belum ada tetap ditampilkan,
 * tetapi diberi tanda "Segera hadir" dan tidak dibuatkan halaman palsu.
 */
class DashboardController extends Controller
{
    /**
     * Menyiapkan nama sapaan dan riwayat cek ide terakhir pengguna.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard.index', [
            // Sapaan memakai nama depan saja, contoh: "Halo Amanda".
            'firstName' => str($user->name)->before(' ')->toString(),

            // Ambil maksimal 3 hasil cek ide terbaru milik pengguna ini.
            'latestIdeaChecks' => $user->ideaChecks()->latest()->limit(3)->get(),
        ]);
    }
}
