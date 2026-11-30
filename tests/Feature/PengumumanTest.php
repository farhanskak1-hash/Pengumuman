<?php

namespace Tests\Feature;

use App\Models\Peserta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PengumumanTest extends TestCase
{
    use RefreshDatabase;

    private function buatPeserta(array $overrides = []): Peserta
    {
        return Peserta::create(array_merge([
            'npm' => '240101001',
            'nama' => 'Budi Santoso',
            'program_studi' => 'Teknik Informatika',
            'status' => Peserta::STATUS_LULUS,
        ], $overrides));
    }

    public function test_ac01_halaman_utama_menampilkan_elemen_wajib(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Hasil Seleksi DIKLATSAR Ke-XXVII UKM MAPAKTI')
            ->assertSee('images/mpk.png', false)
            ->assertSee('Nomor Pokok Mahasiswa (NPM)')
            ->assertSee('CARI HASIL')
            ->assertSee('UKM MAPAKTI');
    }

    public function test_ac02_input_kosong_dan_whitespace_ditolak(): void
    {
        foreach (['', '   '] as $input) {
            $response = $this->from('/')->post('/cari', ['npm' => $input]);

            $response->assertRedirect('/')
                ->assertSessionHasErrors([
                    'npm' => 'Silakan masukkan NPM Anda.',
                ]);
        }
    }

    public function test_ac03_input_nonangka_ditolak(): void
    {
        foreach (['24010A001', '24010-001', '2401 01001', '+240101001'] as $input) {
            $response = $this->from('/')->post('/cari', ['npm' => $input]);

            $response->assertRedirect('/')
                ->assertSessionHasErrors([
                    'npm' => 'NPM hanya boleh berisi angka.',
                ]);
        }
    }

    public function test_ac04_dan_ac06_npm_valid_dan_leading_zero_terjaga(): void
    {
        $peserta = $this->buatPeserta([
            'npm' => '0012345678',
            'nama' => 'Siti Aminah',
            'program_studi' => 'Manajemen',
            'status' => Peserta::STATUS_LULUS,
        ]);

        $response = $this->post('/cari', ['npm' => '0012345678']);

        $response->assertRedirect('/hasil');
        $this->assertEquals($peserta->id, session('hasil_seleksi.peserta_id'));

        $this->get('/hasil')
            ->assertOk()
            ->assertSee('0012345678')
            ->assertSee('Siti Aminah');
    }

    public function test_ac05_npm_lebih_dari_30_digit_ditolak(): void
    {
        $npm31 = str_repeat('1', 31);

        $response = $this->from('/')->post('/cari', ['npm' => $npm31]);

        $response->assertRedirect('/')
            ->assertSessionHasErrors([
                'npm' => 'NPM maksimal terdiri dari 30 digit.',
            ]);
    }

    public function test_ac07_exact_match_menolak_pencarian_parsial(): void
    {
        $this->buatPeserta(['npm' => '240101001']);

        $response = $this->from('/')->post('/cari', ['npm' => '240101']);

        $response->assertRedirect('/')
            ->assertSessionHasErrors([
                'npm' => 'NPM tidak ditemukan. Silakan periksa kembali NPM Anda.',
            ]);
    }

    public function test_ac08_npm_tidak_ditemukan_menampilkan_pesan_sesuai_prd(): void
    {
        $response = $this->from('/')->post('/cari', ['npm' => '999999999']);

        $response->assertRedirect('/')
            ->assertSessionHasErrors([
                'npm' => 'NPM tidak ditemukan. Silakan periksa kembali NPM Anda.',
            ]);
    }

    public function test_ac09_halaman_hasil_lulus_menampilkan_identitas_dan_redaksi_resmi(): void
    {
        $this->buatPeserta([
            'npm' => '240101001',
            'nama' => 'Ahmad Fauzi',
            'program_studi' => 'Teknik Sipil',
            'status' => Peserta::STATUS_LULUS,
        ]);

        $this->post('/cari', ['npm' => '240101001'])->assertRedirect('/hasil');

        $this->get('/hasil')
            ->assertOk()
            ->assertSee('LULUS')
            ->assertSee('Ahmad Fauzi')
            ->assertSee('240101001')
            ->assertSee('Teknik Sipil')
            ->assertSee('Selamat! Anda dinyatakan LULUS seleksi DIKLATSAR Ke-XXVII UKM MAPAKTI. Silakan mengikuti informasi dan instruksi tahap selanjutnya.')
            ->assertSee('KEMBALI KE PENCARIAN')
            ->assertDontSee('Cetak')
            ->assertDontSee('Unduh PDF');
    }

    public function test_ac10_halaman_hasil_tidak_lulus_menampilkan_identitas_dan_redaksi_resmi(): void
    {
        $this->buatPeserta([
            'npm' => '240101002',
            'nama' => 'Dewi Lestari',
            'program_studi' => 'Akuntansi',
            'status' => Peserta::STATUS_TIDAK_LULUS,
        ]);

        $this->post('/cari', ['npm' => '240101002'])->assertRedirect('/hasil');

        $this->get('/hasil')
            ->assertOk()
            ->assertSee('TIDAK LULUS')
            ->assertSee('Dewi Lestari')
            ->assertSee('240101002')
            ->assertSee('Akuntansi')
            ->assertSee('Terima kasih telah mengikuti seleksi DIKLATSAR Ke-XXVII UKM MAPAKTI. Mohon maaf, Anda belum dinyatakan lolos seleksi. Tetap semangat dan jangan menyerah.');
    }

    public function test_ac11_akses_langsung_hasil_tanpa_session_diarahkan_ke_beranda(): void
    {
        $this->get('/hasil')->assertRedirect('/');
    }

    public function test_ac12_dan_ac13_session_10_menit_absolut_dan_refresh_tidak_memperpanjang(): void
    {
        $this->buatPeserta(['npm' => '240101003']);

        $this->post('/cari', ['npm' => '240101003'])->assertRedirect('/hasil');
        $initialExpiry = session('hasil_seleksi.expires_at');

        // Refresh pada menit ke-5: hasil tetap tampil dan expiry tidak berubah
        $this->travel(5)->minutes();
        $this->get('/hasil')->assertOk();
        $this->assertSame($initialExpiry, session('hasil_seleksi.expires_at'));

        // Melewati 10 menit sejak pencarian berhasil: session dihapus dan diarahkan ke /
        $this->travel(301)->seconds();
        $this->get('/hasil')
            ->assertRedirect('/')
            ->assertSessionMissing('hasil_seleksi');
    }

    public function test_ac14_tombol_kembali_menghapus_session_dan_mengarahkan_ke_beranda(): void
    {
        $this->buatPeserta(['npm' => '240101004']);
        $this->post('/cari', ['npm' => '240101004'])->assertRedirect('/hasil');

        $this->post('/kembali')
            ->assertRedirect('/')
            ->assertSessionMissing('hasil_seleksi');

        $this->get('/hasil')->assertRedirect('/');
    }

    public function test_ac15_rate_limit_20_permintaan_per_60_detik(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $response = $this->post('/cari', ['npm' => 'tidak-valid']);
            $this->assertNotEquals(429, $response->getStatusCode(), "Permintaan ke-$i seharusnya belum kena rate limit.");
        }

        $blocked = $this->post('/cari', ['npm' => '240101001']);
        $blocked->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan pencarian. Silakan coba kembali beberapa saat lagi.');
    }

    public function test_ac16_gangguan_database_menampilkan_pesan_umum_tanpa_detail_teknis(): void
    {
        Schema::drop('peserta');

        $response = $this->from('/')->post('/cari', ['npm' => '240101001']);

        $response->assertRedirect('/')
            ->assertSessionHas('system_error', 'Mohon maaf, sistem sedang mengalami gangguan. Silakan coba kembali beberapa saat lagi.');
    }

    public function test_ac17_tidak_ada_endpoint_direktori_publik(): void
    {
        $this->get('/peserta')->assertNotFound();
        $this->get('/api/peserta')->assertNotFound();
    }

    public function test_ac18_header_cache_control_halaman_hasil_no_store_private(): void
    {
        $this->buatPeserta(['npm' => '240101005']);
        $this->post('/cari', ['npm' => '240101005'])->assertRedirect('/hasil');

        $response = $this->get('/hasil');
        $response->assertOk();

        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('private', $cacheControl);
    }

    public function test_peserta_dihapus_saat_session_aktif_diarahkan_ke_beranda(): void
    {
        $peserta = $this->buatPeserta(['npm' => '240101006']);
        $this->post('/cari', ['npm' => '240101006'])->assertRedirect('/hasil');

        DB::table('peserta')->where('id', $peserta->id)->delete();

        $this->get('/hasil')
            ->assertRedirect('/')
            ->assertSessionMissing('hasil_seleksi');
    }
}
