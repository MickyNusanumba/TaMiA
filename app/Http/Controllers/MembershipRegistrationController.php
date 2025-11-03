<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Membership; // Wajib di-import
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class MembershipRegistrationController extends Controller
{
    /**
     * Menyimpan data pelanggan baru (pendaftaran mandiri) ke database.
     */
    public function register(Request $request)
    {
        try {
            // Logika validasi
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'email' => 'required|email|unique:pelanggan,email',
                'nomor_hp' => [
                    'required',
                    'string',
                    'regex:/^[0-9]{10,15}$/',
                    'unique:pelanggan,nomor_hp'
                ],
                'alamat' => 'required|string',
            ], [
                // Pesan validasi (tetap sama)
                'nama.required' => 'Kolom nama wajib diisi.',
                'email.required' => 'Kolom email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Alamat email ini sudah digunakan. Silakan gunakan email lain.',
                'nomor_hp.required' => 'Kolom nomor HP wajib diisi.',
                'nomor_hp.regex' => 'Nomor HP harus berupa angka dan berjumlah 10-15 digit.',
                'nomor_hp.unique' => 'Nomor HP ini sudah terdaftar. Silakan gunakan nomor lain.',
                'alamat.required' => 'Kolom alamat wajib diisi.',
            ]);

            // 1. Buat pelanggan baru dengan membership_id = null
            $validated['membership_id'] = null;
            $pelanggan = Pelanggan::create($validated);
            
            // 2. [PENAMBAHAN LOGIKA] Jalankan auto-assign membership
            // Walaupun hasilnya pasti null, ini memastikan konsistensi sistem.
            $this->checkAndAssignMembership($pelanggan);
            
            // 3. Jika berhasil, kembalikan JSON sukses
            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran member berhasil! Anda akan mendapatkan benefit membership setelah melakukan akumulasi transaksi pertama.'
            ]);
            
        } catch (ValidationException $e) {
            // Jika validasi gagal, kembalikan JSON error (status 422)
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * [FUNGSI BARU] Logika Cek Status Member (Diperlukan oleh welcome.blade.php)
     */
    public function check(Request $request)
    {
        // Validasi input email
        $request->validate(['email' => 'required|email']);
        
        $email = $request->input('email');
        
        // Cari pelanggan dan muat relasi transaksi
        $pelanggan = Pelanggan::where('email', $email)->with('transaksi')->first();
        
        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Akun member dengan email ' . $email . ' tidak ditemukan.'
            ]);
        }

        // Jalankan auto-upgrade/downgrade untuk memastikan status terbaru
        $this->checkAndAssignMembership($pelanggan);
        
        // Muat ulang data membership setelah penentuan status
        $pelanggan->load('membership');

        // Hitung total transaksi
        $totalTransaksi = $pelanggan->transaksi->sum('total');
        $formattedTotal = 'Rp' . number_format($totalTransaksi, 0, ',', '.');
        
        // Tentukan target membership berikutnya (jika ada)
        $memberships = Membership::orderBy('minimal_transaksi', 'asc')->get();
        $targetMembership = null;
        $targetDiskon = 0;
        $minimalTarget = 0;

        foreach ($memberships as $membership) {
            if ($totalTransaksi < $membership->minimal_transaksi) {
                $targetMembership = $membership->nama;
                // Format diskon: hilangkan .00 jika integer
                $targetDiskon = rtrim(rtrim(number_format($membership->diskon, 2), '0'), '.'); 
                $minimalTarget = $membership->minimal_transaksi;
                break;
            }
        }
        
        $selisih = $targetMembership ? $minimalTarget - $totalTransaksi : 0;
        $formattedSelisih = 'Rp' . number_format($selisih, 0, ',', '.');
        $formattedMinimalTarget = 'Rp' . number_format($minimalTarget, 0, ',', '.');
        
        $pelanggan->refresh();

        return response()->json([
            'success' => true,
            'pelanggan' => $pelanggan,
            'has_membership' => $pelanggan->membership_id !== null,
            'formattedTotal' => $formattedTotal,
            'target_membership' => $targetMembership ?? 'Level Tertinggi',
            'target_diskon' => $targetDiskon,
            'formatted_selisih' => $formattedSelisih,
            'formatted_minimal' => $formattedMinimalTarget,
        ]);
    }
    
    /**
     * [HELPER BARU] Upgrade/downgrade membership untuk satu pelanggan spesifik.
     */
    private function checkAndAssignMembership(Pelanggan $pelanggan)
    {
        // Muat relasi transaksi jika belum dimuat
        $pelanggan->loadMissing('transaksi'); 
        
        // Hitung total transaksi pelanggan
        $totalTransaksi = $pelanggan->transaksi->sum('total');

        // Ambil semua membership diurutkan dari minimal_transaksi tertinggi ke terendah
        $memberships = Membership::orderBy('minimal_transaksi', 'desc')->get();

        // Cari membership yang sesuai
        $membershipYangSesuai = null;
        foreach ($memberships as $membership) {
            if ($totalTransaksi >= $membership->minimal_transaksi) {
                $membershipYangSesuai = $membership;
                break;
            }
        }

        // Update membership (bisa naik, turun, atau null) jika berbeda
        $membershipIdBaru = $membershipYangSesuai ? $membershipYangSesuai->id : null;
        
        if ($pelanggan->membership_id !== $membershipIdBaru) {
            $pelanggan->update(['membership_id' => $membershipIdBaru]);
            // Refresh data pelanggan agar instansinya terbaru
            $pelanggan->refresh();
        }
    }
}