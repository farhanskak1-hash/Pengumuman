<?php

namespace App\Http\Controllers;

use App\Http\Requests\CariNpmRequest;
use App\Models\Peserta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    /**
     * Menampilkan halaman pencarian NPM publik.
     */
    public function index(): View
    {
        return view('pencarian');
    }

    /**
     * Memproses pencarian exact match NPM dan menyimpan ID serta batas waktu di session.
     */
    public function cari(CariNpmRequest $request): RedirectResponse
    {
        $npm = $request->validated('npm');

        try {
            $peserta = Peserta::query()
                ->where('npm', $npm)
                ->first();
        } catch (\Throwable $e) {
            Log::error('Gagal mengakses database saat pencarian peserta.', [
                'exception' => $e->getMessage(),
            ]);

            return redirect()
                ->route('pencarian.index')
                ->withInput()
                ->with('system_error', config('pengumuman.messages.system_error'));
        }

        if (! $peserta) {
            return redirect()
                ->route('pencarian.index')
                ->withInput()
                ->withErrors([
                    'npm' => config('pengumuman.messages.npm_not_found'),
                ]);
        }

        if (! $peserta->hasValidStatus()) {
            Log::error('Status peserta tidak valid di database.', [
                'peserta_id' => $peserta->id,
            ]);

            return redirect()
                ->route('pencarian.index')
                ->with('system_error', config('pengumuman.messages.system_error'));
        }

        $ttlMinutes = (int) config('pengumuman.session_ttl_minutes', 10);

        $request->session()->put(config('pengumuman.session_key'), [
            'peserta_id' => $peserta->id,
            'expires_at' => now()->addMinutes($ttlMinutes)->timestamp,
        ]);

        return redirect()->route('hasil.show');
    }

    /**
     * Menampilkan halaman hasil dari session yang sah dan belum kedaluwarsa.
     */
    public function hasil(Request $request): View|RedirectResponse
    {
        $sessionKey = config('pengumuman.session_key');
        $sessionData = $request->session()->get($sessionKey);

        if (! is_array($sessionData) || empty($sessionData['peserta_id']) || empty($sessionData['expires_at'])) {
            return redirect()->route('pencarian.index');
        }

        if (now()->timestamp > (int) $sessionData['expires_at']) {
            $request->session()->forget($sessionKey);

            return redirect()
                ->route('pencarian.index')
                ->with('session_expired', config('pengumuman.messages.session_expired'));
        }

        try {
            $peserta = Peserta::query()->find($sessionData['peserta_id']);
        } catch (\Throwable $e) {
            Log::error('Gagal mengakses database saat memuat halaman hasil.', [
                'exception' => $e->getMessage(),
            ]);

            return redirect()
                ->route('pencarian.index')
                ->with('system_error', config('pengumuman.messages.system_error'));
        }

        if (! $peserta) {
            $request->session()->forget($sessionKey);

            return redirect()->route('pencarian.index');
        }

        if (! $peserta->hasValidStatus()) {
            $request->session()->forget($sessionKey);
            Log::error('Status peserta tidak valid di database saat memuat hasil.', [
                'peserta_id' => $peserta->id,
            ]);

            return redirect()
                ->route('pencarian.index')
                ->with('system_error', config('pengumuman.messages.system_error'));
        }

        $isLulus = $peserta->status === Peserta::STATUS_LULUS;
        $keterangan = $isLulus
            ? config('pengumuman.messages.lulus')
            : config('pengumuman.messages.tidak_lulus');

        return view('hasil', [
            'peserta' => $peserta,
            'isLulus' => $isLulus,
            'keterangan' => $keterangan,
        ]);
    }

    /**
     * Menghapus session hasil lalu mengarahkan pengguna kembali ke halaman pencarian.
     */
    public function kembali(Request $request): RedirectResponse
    {
        $request->session()->forget(config('pengumuman.session_key'));

        return redirect()->route('pencarian.index');
    }
}
