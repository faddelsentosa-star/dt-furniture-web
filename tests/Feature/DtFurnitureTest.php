<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Produk;
use App\Models\ProfilPerusahaan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class DtFurnitureTest extends TestCase
{
    use RefreshDatabase;

    private array $filesBefore = [];

    protected function setUp(): void
    {
        parent::setUp();

        $uploadsDir = public_path('uploads');
        if (File::exists($uploadsDir)) {
            $this->filesBefore = collect(File::allFiles($uploadsDir))
                ->map(fn ($file) => $file->getPathname())
                ->all();
        }
    }

    protected function tearDown(): void
    {
        $uploadsDir = public_path('uploads');
        if (File::exists($uploadsDir)) {
            $filesAfter = collect(File::allFiles($uploadsDir))
                ->map(fn ($file) => $file->getPathname())
                ->all();

            $newFiles = array_diff($filesAfter, $this->filesBefore);
            foreach ($newFiles as $path) {
                File::delete($path);
            }
        }

        parent::tearDown();
    }

    private function loginAsAdmin(): void
    {
        $this->post('/login', [
            'email' => 'admin@dtfurniture.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_public_homepage_and_artikel_detail_render_successfully(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('DT Furniture');
        $response->assertSee('Selengkapnya Tentang Kami');
        $response->assertSee('Lihat Semua Produk');
        $response->assertSee('Lihat Semua Galeri');
        $response->assertSee('Lihat Semua Artikel');

        $artikel = Artikel::firstOrFail();
        $detailResponse = $this->get(route('artikel.show', $artikel->slug));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($artikel->judul);
        $detailResponse->assertSee(route('artikel.index'));
    }

    public function test_multipage_frontend_routes_render_with_active_navigation_and_api_hooks(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('tentang'))
            ->assertStatus(200)
            ->assertSee('Visi Perusahaan')
            ->assertSee('Misi Perusahaan');

        $this->get(route('produk.index'))
            ->assertStatus(200)
            ->assertSee('Katalog Produk Furniture')
            ->assertSee('Sofa L Minimalis Kayu Jati Nordic')
            ->assertSee("fetch('/api/produk?'", false);

        $produk = Produk::firstOrFail();
        $this->get(route('produk.show', $produk->id))
            ->assertStatus(200)
            ->assertSee($produk->nama_produk)
            ->assertSee($produk->harga_format)
            ->assertSee('Pesan via WhatsApp');

        $this->get('/produk/999999')->assertStatus(404);

        $this->get(route('galeri.index'))
            ->assertStatus(200)
            ->assertSee('Galeri Proyek')
            ->assertSee('Proyek Interior Ruang Tamu Villa Lembang')
            ->assertSee("fetch('/api/galeri?'", false);

        $this->get(route('artikel.index'))
            ->assertStatus(200)
            ->assertSee('Artikel, Tips')
            ->assertSee('5 Tips Memilih Furniture Kayu Jati Berkualitas untuk Ruang Tamu')
            ->assertSee("fetch('/api/artikel?'", false);

        $this->get('/artikel/artikel-tidak-ditemukan')->assertStatus(404);

        $this->get(route('kontak'))
            ->assertStatus(200)
            ->assertSee('Informasi Kontak Resmi')
            ->assertSee('info@dtfurniture.com')
            ->assertSee('Chat Langsung via WhatsApp');
    }

    public function test_rest_api_endpoints_and_query_filters(): void
    {
        $this->seed(DatabaseSeeder::class);

        // GET /api/profil
        $profilRes = $this->getJson('/api/profil');
        $profilRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.nama_perusahaan', 'DT Furniture');
        $this->assertStringContainsString('uploads/profil/logo-dt-furniture.png', (string) $profilRes->json('data.logo_url'));

        // GET /api/produk (semua + filter kategori, search, status)
        $produkAll = $this->getJson('/api/produk');
        $produkAll->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('total', 6);
        $this->assertStringContainsString('http', (string) $produkAll->json('data.0.foto_url'));

        $this->getJson('/api/produk?kategori=Sofa')
            ->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.kategori', 'Sofa');

        $this->getJson('/api/produk?search=Jati')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->getJson('/api/produk?status=1')
            ->assertStatus(200)
            ->assertJsonPath('total', 5);

        $this->getJson('/api/produk?status=0')
            ->assertStatus(200)
            ->assertJsonPath('total', 1);

        // GET /api/produk/{id} valid & 404
        $produk = Produk::firstOrFail();
        $this->getJson('/api/produk/' . $produk->id)
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.id', $produk->id);

        $this->getJson('/api/produk/999999')
            ->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('total', 0);

        // GET /api/artikel (semua + filter + detail + 404)
        $artikelAll = $this->getJson('/api/artikel');
        $artikelAll->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('total', 3);
        $this->assertStringContainsString('uploads/artikel/', (string) $artikelAll->json('data.0.thumbnail_url'));

        $this->getJson('/api/artikel?kategori=Tips+Interior')
            ->assertStatus(200)
            ->assertJsonPath('total', 1);

        $this->getJson('/api/artikel?search=Puluhan')
            ->assertStatus(200)
            ->assertJsonPath('total', 1);

        $artikel = Artikel::firstOrFail();
        $this->getJson('/api/artikel/' . $artikel->slug)
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.slug', $artikel->slug);

        $this->getJson('/api/artikel/slug-tidak-ada')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        // GET /api/galeri (semua + search)
        $galeriAll = $this->getJson('/api/galeri');
        $galeriAll->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('total', 4);
        $this->assertStringContainsString('uploads/galeri/', (string) $galeriAll->json('data.0.foto_url'));

        $this->getJson('/api/galeri?search=Lembang')
            ->assertStatus(200)
            ->assertJsonPath('total', 1);
    }

    public function test_admin_routes_are_protected_by_manual_middleware(): void
    {
        $protectedUrls = [
            '/admin/dashboard',
            '/admin/profil',
            '/admin/produk',
            '/admin/artikel',
            '/admin/galeri',
            '/admin/produk/laporan',
            '/admin/produk/pdf',
            '/admin/artikel/laporan',
            '/admin/artikel/pdf',
        ];

        foreach ($protectedUrls as $url) {
            $response = $this->get($url);
            $response->assertRedirect(route('login'));
            $response->assertSessionHas('error');
        }
    }

    public function test_manual_session_login_and_logout_flow(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Akun Demo Admin')
            ->assertSee('admin@dtfurniture.com')
            ->assertSee('password123')
            ->assertSee('Isi Otomatis');

        // Login gagal
        $badLogin = $this->from('/login')->post('/login', [
            'email' => 'admin@dtfurniture.com',
            'password' => 'salah-password',
        ]);
        $badLogin->assertRedirect('/login');
        $badLogin->assertSessionHas('error');

        // Login berhasil
        $goodLogin = $this->post('/login', [
            'email' => 'admin@dtfurniture.com',
            'password' => 'password123',
        ]);
        $goodLogin->assertRedirect(route('admin.dashboard'));
        $goodLogin->assertSessionHas('admin_logged_in', true);

        $dashboard = $this->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Total Produk');
        $dashboard->assertSee('Total Artikel');
        $dashboard->assertSee('Total Galeri');

        // Logout
        $logout = $this->post('/logout');
        $logout->assertRedirect(route('login'));

        // Setelah logout tidak bisa akses admin
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_sidebar_and_dashboard_expose_profil_perusahaan_link_and_page_loads(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->loginAsAdmin();

        $dashboard = $this->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee(route('admin.profil.index'), false);
        $dashboard->assertSee('Profil Perusahaan');
        $dashboard->assertSee('Kelola Profil Perusahaan');

        $profilPage = $this->get(route('admin.profil.index'));
        $profilPage->assertStatus(200);
        $profilPage->assertSee('Edit Data Profil Perusahaan');
        $profilPage->assertSee('name="nama_perusahaan"', false);
        $profilPage->assertSee('name="tagline"', false);
        $profilPage->assertSee('name="tentang_kami"', false);
        $profilPage->assertSee('name="visi"', false);
        $profilPage->assertSee('name="misi"', false);
        $profilPage->assertSee('name="alamat"', false);
        $profilPage->assertSee('name="telepon"', false);
        $profilPage->assertSee('name="email"', false);
        $profilPage->assertSee('name="logo"', false);
        $profilPage->assertSee('logo-dt-furniture.png');
    }

    public function test_validation_errors_on_all_crud_modules(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->loginAsAdmin();

        $this->post(route('admin.profil.store'), [])
            ->assertSessionHasErrors(['nama_perusahaan', 'tentang_kami', 'visi', 'misi', 'alamat', 'telepon', 'email']);

        $this->post(route('admin.produk.store'), [])
            ->assertSessionHasErrors(['nama_produk', 'kategori', 'harga', 'deskripsi', 'status_tersedia']);

        $this->post(route('admin.artikel.store'), [])
            ->assertSessionHasErrors(['judul', 'kategori', 'konten', 'tanggal_publikasi']);

        $this->post(route('admin.galeri.store'), [])
            ->assertSessionHasErrors(['judul', 'foto']);
    }

    public function test_profil_perusahaan_update_and_logo_replacement(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->loginAsAdmin();

        $profil = ProfilPerusahaan::firstOrFail();
        // Pastikan test tidak menghapus file logo hasil seeder
        $profil->update(['logo' => null]);

        $logo1 = UploadedFile::fake()->image('logo-baru-1.png', 200, 200);
        $this->put(route('admin.profil.update', $profil), [
            'nama_perusahaan' => 'DT Furniture Indonesia',
            'tagline' => 'Kualitas Kayu Terbaik',
            'tentang_kami' => 'Deskripsi tentang kami terbaru.',
            'visi' => 'Visi terbaru.',
            'misi' => 'Misi terbaru.',
            'alamat' => 'Jl. Jati No. 10, Jepara',
            'telepon' => '081234567899',
            'email' => 'kontak@dtfurniture.com',
            'logo' => $logo1,
        ])->assertRedirect(route('admin.profil.index'));

        $profil->refresh();
        $firstLogoPath = $profil->logo;
        $this->assertNotNull($firstLogoPath);
        $this->assertStringStartsWith('uploads/profil/', $firstLogoPath);
        $this->assertFileExists(public_path($firstLogoPath));

        // Ganti logo lagi dan pastikan logo lama terhapus
        $logo2 = UploadedFile::fake()->image('logo-baru-2.png', 200, 200);
        $this->put(route('admin.profil.update', $profil), [
            'nama_perusahaan' => 'DT Furniture Indonesia',
            'tagline' => 'Kualitas Kayu Terbaik',
            'tentang_kami' => 'Deskripsi tentang kami terbaru.',
            'visi' => 'Visi terbaru.',
            'misi' => 'Misi terbaru.',
            'alamat' => 'Jl. Jati No. 10, Jepara',
            'telepon' => '081234567899',
            'email' => 'kontak@dtfurniture.com',
            'logo' => $logo2,
        ])->assertRedirect(route('admin.profil.index'));

        $profil->refresh();
        $this->assertNotEquals($firstLogoPath, $profil->logo);
        $this->assertFileDoesNotExist(public_path($firstLogoPath));
        $this->assertFileExists(public_path($profil->logo));
    }

    public function test_produk_crud_with_upload_replace_and_delete(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->loginAsAdmin();

        $foto1 = UploadedFile::fake()->image('produk1.png', 300, 300);
        $this->post(route('admin.produk.store'), [
            'nama_produk' => 'Meja Kopi Jati Test',
            'kategori' => 'Meja',
            'harga' => 1750000,
            'deskripsi' => 'Meja kopi kayu jati solid.',
            'status_tersedia' => '1',
            'foto' => $foto1,
        ])->assertRedirect(route('admin.produk.index'));

        $produk = Produk::where('nama_produk', 'Meja Kopi Jati Test')->firstOrFail();
        $fotoPath1 = $produk->foto;
        $this->assertStringStartsWith('uploads/produk/', $fotoPath1);
        $this->assertFileExists(public_path($fotoPath1));

        // Update dengan foto baru
        $foto2 = UploadedFile::fake()->image('produk2.png', 300, 300);
        $this->put(route('admin.produk.update', $produk), [
            'nama_produk' => 'Meja Kopi Jati Updated',
            'kategori' => 'Meja',
            'harga' => 1950000,
            'deskripsi' => 'Meja kopi kayu jati solid edisi baru.',
            'status_tersedia' => '0',
            'foto' => $foto2,
        ])->assertRedirect(route('admin.produk.index'));

        $produk->refresh();
        $this->assertEquals('Meja Kopi Jati Updated', $produk->nama_produk);
        $this->assertFalse($produk->status_tersedia);
        $this->assertFileDoesNotExist(public_path($fotoPath1));
        $this->assertFileExists(public_path($produk->foto));

        $fotoPath2 = $produk->foto;
        $this->delete(route('admin.produk.destroy', $produk))
            ->assertRedirect(route('admin.produk.index'));

        $this->assertDatabaseMissing('produks', ['id' => $produk->id]);
        $this->assertFileDoesNotExist(public_path($fotoPath2));
    }

    public function test_artikel_crud_with_upload_replace_and_delete(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->loginAsAdmin();

        $thumb1 = UploadedFile::fake()->image('thumb1.png', 300, 200);
        $this->post(route('admin.artikel.store'), [
            'judul' => 'Artikel Uji Furniture Modern',
            'kategori' => 'Tips Interior',
            'konten' => 'Konten lengkap artikel uji coba.',
            'tanggal_publikasi' => '2026-12-01',
            'thumbnail' => $thumb1,
        ])->assertRedirect(route('admin.artikel.index'));

        $artikel = Artikel::where('judul', 'Artikel Uji Furniture Modern')->firstOrFail();
        $thumbPath1 = $artikel->thumbnail;
        $this->assertStringStartsWith('uploads/artikel/', $thumbPath1);
        $this->assertFileExists(public_path($thumbPath1));

        // Update thumbnail
        $thumb2 = UploadedFile::fake()->image('thumb2.png', 300, 200);
        $this->put(route('admin.artikel.update', $artikel), [
            'judul' => 'Artikel Uji Furniture Modern Revisi',
            'kategori' => 'Inspirasi Desain',
            'konten' => 'Konten revisi artikel.',
            'tanggal_publikasi' => '2026-12-05',
            'thumbnail' => $thumb2,
        ])->assertRedirect(route('admin.artikel.index'));

        $artikel->refresh();
        $this->assertFileDoesNotExist(public_path($thumbPath1));
        $this->assertFileExists(public_path($artikel->thumbnail));

        $thumbPath2 = $artikel->thumbnail;
        $this->delete(route('admin.artikel.destroy', $artikel))
            ->assertRedirect(route('admin.artikel.index'));

        $this->assertDatabaseMissing('artikels', ['id' => $artikel->id]);
        $this->assertFileDoesNotExist(public_path($thumbPath2));
    }

    public function test_galeri_crud_with_upload_replace_and_delete(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->loginAsAdmin();

        $foto1 = UploadedFile::fake()->image('galeri1.png', 300, 200);
        $this->post(route('admin.galeri.store'), [
            'judul' => 'Proyek Uji Interior Kantor',
            'keterangan' => 'Pemasangan meja meeting jati.',
            'foto' => $foto1,
        ])->assertRedirect(route('admin.galeri.index'));

        $galeri = Galeri::where('judul', 'Proyek Uji Interior Kantor')->firstOrFail();
        $fotoPath1 = $galeri->foto;
        $this->assertStringStartsWith('uploads/galeri/', $fotoPath1);
        $this->assertFileExists(public_path($fotoPath1));

        $foto2 = UploadedFile::fake()->image('galeri2.png', 300, 200);
        $this->put(route('admin.galeri.update', $galeri), [
            'judul' => 'Proyek Uji Interior Kantor Updated',
            'keterangan' => 'Keterangan diperbarui.',
            'foto' => $foto2,
        ])->assertRedirect(route('admin.galeri.index'));

        $galeri->refresh();
        $this->assertFileDoesNotExist(public_path($fotoPath1));
        $this->assertFileExists(public_path($galeri->foto));

        $fotoPath2 = $galeri->foto;
        $this->delete(route('admin.galeri.destroy', $galeri))
            ->assertRedirect(route('admin.galeri.index'));

        $this->assertDatabaseMissing('galeris', ['id' => $galeri->id]);
        $this->assertFileDoesNotExist(public_path($fotoPath2));
    }

    public function test_laporan_preview_and_pdf_export_endpoints(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->loginAsAdmin();

        $this->get(route('admin.produk.laporan'))
            ->assertStatus(200)
            ->assertSee('Sofa L Minimalis Kayu Jati Nordic');

        $this->get(route('admin.artikel.laporan'))
            ->assertStatus(200)
            ->assertSee('5 Tips Memilih Furniture Kayu Jati Berkualitas untuk Ruang Tamu');

        $produkPdf = $this->get(route('admin.produk.pdf'));
        $produkPdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $produkPdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $produkPdf->getContent());

        $produkDownload = $this->get(route('admin.produk.pdf', ['download' => 1]));
        $produkDownload->assertStatus(200);
        $this->assertStringContainsString('attachment', (string) $produkDownload->headers->get('content-disposition'));

        $artikelPdf = $this->get(route('admin.artikel.pdf'));
        $artikelPdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $artikelPdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $artikelPdf->getContent());
    }
}
