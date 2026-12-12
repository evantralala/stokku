<?php

namespace Tests\Feature;

use App\Models\Cabang;
use App\Models\Notifikasi;
use App\Models\User;
use App\Services\NotifikasiService;
use App\Support\Bahasa;
use App\Support\DaftarBantuan;
use App\Support\Kalimat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use ReflectionClass;
use Tests\TestCase;

class BahasaTest extends TestCase
{
    use RefreshDatabase;

    private function kamusEn(): array
    {
        return json_decode(File::get(lang_path('en.json')), true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_bawaan_bahasa_inggris(): void
    {
        config(['app.bahasa_bawaan' => 'en']);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Welcome back')
            ->assertSee('aria-current="true" aria-label="English"', false);
    }

    public function test_cookie_id_membuat_halaman_berbahasa_indonesia(): void
    {
        config(['app.bahasa_bawaan' => 'en']);

        $this->withUnencryptedCookie(Bahasa::COOKIE, 'id')
            ->get(route('login'))
            ->assertOk()
            ->assertSee('<html lang="id">', false)
            ->assertSee('Selamat datang kembali')
            ->assertSee('aria-current="true" aria-label="Bahasa Indonesia"', false);
    }

    public function test_cookie_en_membuat_halaman_berbahasa_inggris(): void
    {
        $this->withUnencryptedCookie(Bahasa::COOKIE, 'en')
            ->get(route('login'))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Welcome back')
            ->assertSee('Sign In')
            ->assertDontSee('Selamat datang kembali')
            ->assertSee('aria-current="true" aria-label="English"', false);
    }

    public function test_cookie_tidak_dikenal_kembali_ke_bahasa_bawaan(): void
    {
        config(['app.bahasa_bawaan' => 'en']);

        $this->withUnencryptedCookie(Bahasa::COOKIE, 'fr')
            ->get(route('login'))
            ->assertSee('<html lang="en">', false)
            ->assertSee('Welcome back');
    }

    public function test_route_bahasa_menyimpan_cookie_setahun_dan_kembali_ke_halaman_asal(): void
    {
        $respons = $this->from(route('login'))->get('/bahasa/en');

        $respons->assertRedirect(route('login'))->assertCookie(Bahasa::COOKIE, 'en', false);

        $cookie = collect($respons->headers->getCookies())->first(fn ($c) => $c->getName() === Bahasa::COOKIE);
        $this->assertGreaterThan(now()->addDays(364)->getTimestamp(), $cookie->getExpiresTime());

        $this->from(route('login'))->get('/bahasa/id')->assertCookie(Bahasa::COOKIE, 'id', false);
    }

    public function test_bahasa_tidak_dikenal_ditolak(): void
    {
        $this->get('/bahasa/fr')->assertNotFound();
        $this->get('/bahasa/EN')->assertNotFound();
    }

    public function test_tidak_kembali_ke_situs_lain(): void
    {
        $this->from('https://situs-lain.test/halaman')->get('/bahasa/en')->assertRedirect(url('/'));
    }

    public function test_halaman_admin_dan_galat_ikut_bahasa_inggris(): void
    {
        $gudang = Cabang::create(['kode' => 'GP', 'nama' => 'Gudang Pusat', 'jenis' => Cabang::JENIS_PUSAT]);
        $pusat = User::factory()->adminPusat($gudang->id)->create();

        $this->withUnencryptedCookie(Bahasa::COOKIE, 'en')
            ->actingAs($pusat)
            ->get(route('pusat.dashboard'))
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee('class="pilih-bahasa"', false)
            ->assertSee('Sign Out')
            ->assertSee('Central Admin');

        $this->withUnencryptedCookie(Bahasa::COOKIE, 'en')
            ->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Page Not Found')
            ->assertSee('Back to home');
    }

    public function test_lupa_password_ikut_bahasa_pilihan(): void
    {
        $this->withUnencryptedCookie(Bahasa::COOKIE, 'en')
            ->followingRedirects()
            ->get(route('password.request'))
            ->assertSee('To change your password, please contact the Main Admin.');
    }

    public function test_notifikasi_tersimpan_bahasa_indonesia_dan_tampil_sesuai_bahasa_pembaca(): void
    {
        $gudang = Cabang::create(['kode' => 'GP', 'nama' => 'Gudang Pusat', 'jenis' => Cabang::JENIS_PUSAT]);
        $pusat = User::factory()->adminPusat($gudang->id)->create();

        app(NotifikasiService::class)->kirim(
            collect([$pusat]),
            Kalimat::buat('Kiriman :nomor dalam perjalanan', ['nomor' => 'KR-1']),
            Kalimat::gabung([Kalimat::buat(':n barang', ['n' => 3]), Kalimat::buat('putuskan sebelum :waktu', ['waktu' => Kalimat::tanggal(Carbon::parse('2026-12-17 10:00'), 'j M, H.i')])]),
        );

        $notif = Notifikasi::first();
        $this->assertSame('Kiriman KR-1 dalam perjalanan', $notif->judul);
        $this->assertSame('3 barang, putuskan sebelum 17 Des, 10.00', $notif->keterangan);

        $this->withUnencryptedCookie(Bahasa::COOKIE, 'en')
            ->actingAs($pusat)
            ->get(route('notifikasi'))
            ->assertOk()
            ->assertSee('Shipment KR-1 on the way')
            ->assertSee('3 items, decide before 17 Dec, 10.00')
            ->assertDontSee('dalam perjalanan');

        $this->withUnencryptedCookie(Bahasa::COOKIE, 'id')
            ->actingAs($pusat)
            ->get(route('notifikasi'))
            ->assertSee('Kiriman KR-1 dalam perjalanan');
    }

    public function test_isi_bantuan_punya_terjemahan(): void
    {
        $kamus = $this->kamusEn();
        $hilang = [];
        $topik = [...DaftarBantuan::UMUM, ...array_merge(...array_values(DaftarBantuan::TOPIK))];

        foreach ($topik as $t) {
            foreach ([$t['judul'], $t['ringkas'], ...($t['langkah'] ?? []), ...($t['tips'] ?? [])] as $teks) {
                $teks = is_array($teks) ? $teks['teks'] : $teks;

                if (! array_key_exists($teks, $kamus)) {
                    $hilang[] = $teks;
                }
            }
        }

        $this->assertSame([], $hilang);
    }

    public function test_semua_kunci_terjemahan_di_kode_ada_di_en_json(): void
    {
        $kamus = $this->kamusEn();
        $hilang = [];

        foreach ([app_path(), resource_path('views'), base_path('routes')] as $folder) {
            foreach (File::allFiles($folder) as $berkas) {
                if ($berkas->getExtension() !== 'php') {
                    continue;
                }

                preg_match_all("/(?:__|trans|@lang|Kalimat::buat)\(\s*'((?:[^'\\\\]|\\\\.)*)'/", $berkas->getContents(), $hasil);

                foreach ($hasil[1] as $kunci) {
                    $kunci = stripslashes($kunci);

                    if (! array_key_exists($kunci, $kamus)) {
                        $hilang[] = $kunci.'  ('.$berkas->getRelativePathname().')';
                    }
                }
            }
        }

        $this->assertSame([], array_values(array_unique($hilang)));
    }

    public function test_teks_javascript_terdaftar_dan_diterjemahkan(): void
    {
        $kamus = $this->kamusEn();
        $dipakai = [];

        foreach (File::allFiles(resource_path('js')) as $berkas) {
            preg_match_all("/\\bt\(\s*'((?:[^'\\\\]|\\\\.)*)'/", $berkas->getContents(), $hasil);
            array_push($dipakai, ...array_map('stripslashes', $hasil[1]));
        }

        $dipakai = array_values(array_unique($dipakai));
        sort($dipakai);
        $terdaftar = Bahasa::KUNCI_JS;
        sort($terdaftar);

        $this->assertSame($dipakai, $terdaftar);
        $this->assertSame([], array_values(array_diff($dipakai, array_keys($kamus))));
    }

    public function test_menu_dan_peran_diterjemahkan(): void
    {
        $kamus = $this->kamusEn();
        $menu = (new ReflectionClass(\App\View\MenuSidebar::class))->getConstant('MENU');
        $teks = array_values(User::LABEL_ROLE);

        foreach ($menu as $grupPerRole) {
            foreach ($grupPerRole as $grup => $daftar) {
                $teks[] = $grup;

                foreach ($daftar as $item) {
                    $teks[] = $item['label'];
                    $teks[] = $item['pendek'] ?? $item['label'];
                }
            }
        }

        $this->assertSame([], array_values(array_diff(array_unique($teks), array_keys($kamus))));
    }

    public function test_bentuk_jamak_bahasa_inggris_mengikuti_angka(): void
    {
        app()->setLocale('en');

        $this->assertSame('1 item', __(':n barang', ['n' => 1]));
        $this->assertSame('3 items', __(':n barang', ['n' => 3]));
        $this->assertSame('Low stock for <b>1</b> item', __('Stok kurang :n barang', ['n' => '<b>1</b>']));
        $this->assertSame('1 material has negative stock', __(':n bahan stoknya minus', ['n' => 1]));
        $this->assertSame('2 materials have negative stock', __(':n bahan stoknya minus', ['n' => 2]));

        app()->setLocale('id');

        $this->assertSame('1 barang', __(':n barang', ['n' => 1]));
    }

    public function test_placeholder_terjemahan_sama_dengan_kuncinya(): void
    {
        $salah = [];

        foreach ($this->kamusEn() as $kunci => $terjemahan) {
            preg_match_all('/:[a-z_]+/', $kunci, $a);
            preg_match_all('/:[a-z_]+/', $terjemahan, $b);
            $a = array_unique($a[0]);
            $b = array_unique($b[0]);
            sort($a);
            sort($b);

            preg_match_all('/\[\[(\w+)\|[^|\]]*\|[^\]]*\]\]/', $terjemahan, $jamak);
            $jamakAsing = array_diff(array_map(fn ($n) => ':'.$n, $jamak[1]), $a);

            if ($a !== $b || trim($terjemahan) === '' || $jamakAsing !== []) {
                $salah[] = $kunci;
            }
        }

        $this->assertSame([], $salah);
    }

    public function test_teks_javascript_dikirim_hanya_di_bahasa_inggris(): void
    {
        $this->withUnencryptedCookie(Bahasa::COOKIE, 'id')
            ->get(route('login'))
            ->assertSee('window.I18N = {}', false);

        $this->withUnencryptedCookie(Bahasa::COOKIE, 'en')
            ->get(route('login'))
            ->assertSee('"Tampilkan kata sandi":"Show password"', false);
    }
}
