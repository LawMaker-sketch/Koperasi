<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KoperasiFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_route_renders_login_page_when_unauthenticated(): void
    {
        // Halaman pertama saat masuk website berada di dashboard/halaman login
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Masuk ke Sistem');
        $response->assertSee('Koperasi Sekolah');
    }

    public function test_superadmin_dashboard_is_removed_and_kasir_dashboard_is_unified(): void
    {
        $kasir = User::where('role', 'kasir')->first() ?: User::where('username', 'kasir')->first();
        $this->actingAs($kasir);

        $dashboard = $this->get(route('dashboard'));
        $dashboard->assertStatus(200);

        // Superadmin dashboard Ibu Hj. Suryani sudah dihapus total
        $dashboard->assertDontSee('PANEL SUPER ADMIN');
        $dashboard->assertDontSee('Estimasi Margin Laba');
        $dashboard->assertDontSee('Dashboard Pengawas');

        // Menampilkan kasir operasional
        $dashboard->assertSee('Mulai Penjualan Baru (POS)');
        $dashboard->assertSee('Catat Pengeluaran Toko');
        $dashboard->assertSee('Belum Ada Transaksi'); // Bersih mulai dari awal
    }

    public function test_kasir_pos_page_loads_with_required_features(): void
    {
        $kasir = User::where('role', 'kasir')->first() ?: User::where('username', 'kasir')->first();
        $this->actingAs($kasir);

        $kasirPage = $this->get(route('kasir.index'));
        $kasirPage->assertStatus(200);
        $kasirPage->assertSee('Kasir Penjualan');
        $kasirPage->assertSee('Catat Sebagai Kasbon');
        $kasirPage->assertSee('Cetak Nota');

        // Pilihan Siswa Umum (Tunai Langsung) sudah dihapus
        $kasirPage->assertDontSee('Siswa Umum (Tunai Langsung)');
    }

    public function test_kasbon_checkout_creates_anggota_and_records_debt(): void
    {
        $kasir = User::where('role', 'kasir')->first() ?: User::first();
        $this->actingAs($kasir);

        $barang = Barang::where('stok', '>', 5)->first();
        $this->assertNotNull($barang, 'Barang harus ada untuk checkout');

        $cartItems = [
            [
                'id' => $barang->id,
                'name' => $barang->nama_barang,
                'price' => $barang->harga_jual,
                'qty' => 2,
            ],
        ];

        $totalBelanja = $barang->harga_jual * 2;

        $response = $this->post(route('kasir.checkout'), [
            'items' => json_encode($cartItems),
            'metode_pembayaran' => 'kasbon',
            'kasbon_nama' => 'Rian Pratama',
            'kasbon_jenis' => 'siswa',
            'kasbon_kelas' => 'Kelas XI-RPL 2',
            'kasbon_nohp' => '08987654321',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        // Anggota baru berhasil terdaftar di data anggota/kasbon
        $anggota = Anggota::where('nama', 'Rian Pratama')->first();
        $this->assertNotNull($anggota);
        $this->assertEquals('siswa', $anggota->jenis);
        $this->assertEquals('Kelas XI-RPL 2', $anggota->kelas_jurusan);
        $this->assertEquals('08987654321', $anggota->no_hp);
        $this->assertEquals($totalBelanja, $anggota->total_kasbon);
    }

    public function test_can_create_and_update_barang_with_image(): void
    {
        Storage::fake('public');

        $user = User::first();
        $this->actingAs($user);

        $file = UploadedFile::fake()->image('buku_tulis.jpg', 600, 600);

        $response = $this->post(route('barang.store'), [
            'nama_barang' => 'Buku Gambar A3',
            'kategori' => 'Alat Tulis',
            'harga_beli' => 5000,
            'harga_jual' => 8000,
            'stok' => 20,
            'satuan' => 'Buku',
            'gambar' => $file,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('barang.index'));

        $barang = Barang::where('nama_barang', 'Buku Gambar A3')->first();
        $this->assertNotNull($barang);
        $this->assertNotNull($barang->gambar);
        Storage::disk('public')->assertExists($barang->gambar);

        // Test update image
        $newFile = UploadedFile::fake()->image('buku_gambar_baru.png', 600, 600);
        $updateResponse = $this->put(route('barang.update', $barang->id), [
            'nama_barang' => 'Buku Gambar A3 Premium',
            'kategori' => 'Alat Tulis',
            'harga_beli' => 6000,
            'harga_jual' => 9000,
            'stok' => 25,
            'satuan' => 'Buku',
            'gambar' => $newFile,
        ]);

        $updateResponse->assertSessionHasNoErrors();
        $barang->refresh();
        $this->assertEquals('Buku Gambar A3 Premium', $barang->nama_barang);
        Storage::disk('public')->assertExists($barang->gambar);

        // Test direct photo upload
        $directFile = UploadedFile::fake()->image('direct_photo.jpg', 400, 400);
        $directResponse = $this->post(route('barang.upload-foto', $barang->id), [
            'gambar' => $directFile,
        ]);
        $directResponse->assertSessionHasNoErrors();
        $barang->refresh();
        Storage::disk('public')->assertExists($barang->gambar);
    }
}
