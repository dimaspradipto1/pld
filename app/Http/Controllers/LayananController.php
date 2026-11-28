<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LayananController extends Controller
{
    /**
     * Pastikan 4 Layanan Utama ULD tersedia di database.
     */
    public static function ensureDefaultLayanans(): void
    {
        try {
            $first = Layanan::orderBy('urutan')->first();
            $hasOldFikesDefault = $first && str_contains(strtolower((string) $first->judul), 'kesehatan');

            if (Layanan::count() === 0 || $hasOldFikesDefault) {
                if ($hasOldFikesDefault) {
                    Layanan::query()->delete();
                }

                $defaults = [
                    [
                        'icon'        => 'bi-person-raised-hand',
                        'judul'       => 'Pendampingan Mahasiswa',
                        'dasar_hukum' => 'Pendampingan Akademik & Mobilitas',
                        'link'        => '',
                        'deskripsi'   => 'Layanan pendampingan akademik dan non-akademik bagi mahasiswa disabilitas melalui dukungan notetaker, reader, juru bahasa isyarat (BISINDO), serta pendampingan mobilitas di lingkungan kampus.',
                        'rincian'     => "Pendampingan pencatatan materi kuliah (Notetaker)\nJuru Bahasa Isyarat (BISINDO) perkuliahan & kegiatan kampus\nPendamping pembaca (Reader) & orientasi mobilitas\nPendampingan sebaya (Peer Support & Volunteer Inklusif)",
                        'urutan'      => 1,
                        'aktif'       => true,
                    ],
                    [
                        'icon'        => 'bi-clipboard2-pulse-fill',
                        'judul'       => 'Asesmen Kebutuhan',
                        'dasar_hukum' => 'Identifikasi & Akomodasi Layak',
                        'link'        => '',
                        'deskripsi'   => 'Proses identifikasi dan pemetaan profil kebutuhan fungsional serta akademik mahasiswa disabilitas sejak awal perkuliahan guna merancang akomodasi pembelajaran dan ujian yang layak.',
                        'rincian'     => "Asesmen awal kebutuhan belajar mahasiswa baru disabilitas\nRekomendasi akomodasi metode pembelajaran bagi dosen\nPenyesuaian waktu, format, dan ruang ujian (Akomodasi Ujian)\nEvaluasi berkala perkembangan akademik mahasiswa",
                        'urutan'      => 2,
                        'aktif'       => true,
                    ],
                    [
                        'icon'        => 'bi-laptop-fill',
                        'judul'       => 'Teknologi Asistif',
                        'dasar_hukum' => 'Perangkat & Media Aksesibel',
                        'link'        => '',
                        'deskripsi'   => 'Penyediaan perangkat keras dan perangkat lunak bantu (assistive technology) serta konversi materi ajar ke dalam format digital yang aksesibel untuk menunjang kemandirian belajar mahasiswa.',
                        'rincian'     => "Perangkat lunak pembaca layar (Screen Reader) & pembesar layar\nKonversi bahan ajar ke format audio, digital aksesibel, & Braille\nAlat bantu dengar & transkripsi suara-ke-teks (Speech-to-Text)\nPeminjaman perangkat bantu belajar di Resource Center ULD",
                        'urutan'      => 3,
                        'aktif'       => true,
                    ],
                    [
                        'icon'        => 'bi-chat-heart-fill',
                        'judul'       => 'Konsultasi dan Pengaduan',
                        'dasar_hukum' => 'Konseling & Advokasi Hak',
                        'link'        => '',
                        'deskripsi'   => 'Layanan konsultasi akademik, konseling psikososial, serta kanal pengaduan resmi terkait hambatan aksesibilitas fisik maupun non-fisik dengan jaminan kerahasiaan dan tindak lanjut responsif.',
                        'rincian'     => "Konseling psikologis & dukungan kesehatan mental mahasiswa\nKonsultasi bagi dosen & tendik terkait layanan inklusif\nKanal pengaduan hambatan fasilitas & perlakuan diskriminatif\nAdvokasi pemenuhan hak belajar mahasiswa disabilitas",
                        'urutan'      => 4,
                        'aktif'       => true,
                    ],
                ];

                foreach ($defaults as $d) {
                    Layanan::create($d);
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika tabel belum siap
        }
    }

    public function index(): View
    {
        static::ensureDefaultLayanans();
        $prodis = Layanan::orderBy('urutan')->get();

        return view('pages.layanan.index', compact('prodis'));
    }

    public function updateAll(Request $request): RedirectResponse
    {
        $request->validate([
            'prodis'         => ['required', 'array', 'min:1'],
            'prodis.*.judul' => ['required', 'string', 'max:255'],
            'prodis.*.icon'  => ['required', 'string', 'max:100'],
            'prodis.*.link'  => ['nullable', 'string', 'max:500'],
        ], [
            'prodis.*.judul.required' => 'Nama Program Studi tidak boleh kosong.',
            'prodis.*.icon.required'  => 'Icon Program Studi tidak boleh kosong.',
        ]);

        $submittedIds = [];
        $prodisInput = $request->input('prodis', []);

        foreach ($prodisInput as $index => $data) {
            $id = !empty($data['id']) ? $data['id'] : null;
            $linkValue = !empty(trim($data['link'] ?? '')) ? trim($data['link']) : null;
            if ($linkValue && !str_starts_with($linkValue, 'http://') && !str_starts_with($linkValue, 'https://') && !str_starts_with($linkValue, '/') && !str_starts_with($linkValue, '#')) {
                $linkValue = 'https://' . $linkValue;
            }

            $payload = [
                'icon'        => $data['icon'] ?? 'bi-mortarboard-fill',
                'judul'       => $data['judul'],
                'dasar_hukum' => $data['dasar_hukum'] ?? null,
                'link'        => $linkValue,
                'deskripsi'   => !empty($data['deskripsi']) ? $data['deskripsi'] : $data['judul'],
                'rincian'     => !empty($data['rincian']) ? $data['rincian'] : null,
                'urutan'      => $index + 1,
                'aktif'       => isset($data['aktif']) && $data['aktif'] == '1',
            ];

            if ($id && ($existing = Layanan::find($id))) {
                $existing->update($payload);
                $submittedIds[] = $existing->id;
            } else {
                $new = Layanan::create($payload);
                $submittedIds[] = $new->id;
            }
        }

        if (!empty($submittedIds)) {
            Layanan::whereNotIn('id', $submittedIds)->delete();
        }

        alert()->success('Berhasil!', 'Pengaturan Link Menu Program Studi berhasil disimpan.');

        return redirect()->route('layanan.index');
    }
}
