<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LayananController extends Controller
{
    /**
     * Daftar 5 Layanan Pendidikan Inklusif resmi sesuai Buku Panduan Disabilitas PLD UIS 2025 (Bab III A–E).
     */
    public static function officialDefaults(): array
    {
        return [
            [
                'icon'        => 'bi-person-plus-fill',
                'judul'       => 'Layanan Mahasiswa Baru',
                'dasar_hukum' => 'Bab III.A · PMB Jalur Disabilitas TA 2026/2027',
                'link'        => null,
                'deskripsi'   => '<p>Pada tahun akademik 2026/2027, Universitas Ibnu Sina (UIS) untuk pertama kalinya membuka penerimaan mahasiswa baru melalui jalur disabilitas. Terlepas dari jalur seleksi yang ditempuh, setiap calon mahasiswa penyandang disabilitas berhak mendapatkan bantuan teknis serta akomodasi yang layak agar dapat mengikuti seluruh proses seleksi dan perkuliahan secara setara.</p>',
                'rincian'     => '<ol class="mb-0">'
                    . '<li class="mb-2">Bila diperlukan, PLD mendampingi proses pendaftaran langkah demi langkah. Mulai dari pembayaran biaya seleksi hingga pengisian formulir admisi daring.</li>'
                    . '<li class="mb-2"><strong>Kebutuhan pendamping tes disesuaikan dengan ragam disabilitas:</strong>'
                    . '<ul class="mt-2">'
                    . '<li><strong>Tuna Rungu:</strong> Individu yang mengalami kekurangan atau kehilangan indera pendengaran sehingga tidak mampu menangkap rangsangan bunyi.</li>'
                    . '<li><strong>Tuna Daksa:</strong> Kondisi seseorang dengan tubuh tidak sempurna sehingga membatasi fungsi fisik, pergerakan atau ketangkasan.</li>'
                    . '<li><strong>Tuna Grahita:</strong> Kondisi ketika seseorang memiliki kemampuan intelektual dan kognitif di bawah rata-rata.</li>'
                    . '</ul></li>'
                    . '<li>Pada hari pelaksanaan tes TPA, Wawancara dan Kesehatan, PLD menyelenggarakan <strong>Asesmen Dukungan Keluarga</strong> yang wajib dihadiri wali atau anggota keluarga yang mewakili. Asesmen ini memetakan kebutuhan awal dan dukungan rumah tangga selama studi.</li>'
                    . '</ol>',
                'urutan'      => 1,
                'aktif'       => true,
            ],
            [
                'icon'        => 'bi-compass-fill',
                'judul'       => 'Layanan Pendampingan Prakuliah',
                'dasar_hukum' => 'Bab III.B · Orientasi Kampus Inklusif',
                'link'        => null,
                'deskripsi'   => '<p>Untuk membantu adaptasi mahasiswa baru penyandang disabilitas terhadap lingkungan kampus, PLD menyelenggarakan <strong>Orientasi Kampus Inklusif</strong> menjelang program pengenalan kehidupan kampus atau PKKMB UIS.</p>',
                'rincian'     => '<ul class="mb-0">'
                    . '<li class="mb-2">Pengenalan hak mahasiswa penyandang disabilitas dan prosedur layanan resmi PLD UIS.</li>'
                    . '<li class="mb-2">Pengenalan rute aksesibel kampus (ramp, lift disabilitas Gedung C &amp; F, jalur khusus, dan titik kumpul).</li>'
                    . '<li class="mb-2">Tata cara pengajuan permohonan akomodasi yang layak serta layanan pengaduan.</li>'
                    . '<li class="mb-2">Simulasi situasi kelas inklusif menjelang perkuliahan aktif.</li>'
                    . '<li><strong>Tim Pendamping Prakuliah</strong> disiapkan paling lambat satu hari (H-1) sebelum kegiatan pengenalan kampus (PKKMB) dimulai.</li>'
                    . '</ul>',
                'urutan'      => 2,
                'aktif'       => true,
            ],
            [
                'icon'        => 'bi-mortarboard-fill',
                'judul'       => 'Layanan Kelas Inklusif',
                'dasar_hukum' => 'Bab III.C · Pedoman Pembelajaran Inklusif',
                'link'        => null,
                'deskripsi'   => '<p>Kebutuhan belajar setiap mahasiswa dapat berbeda meskipun ragam disabilitasnya sama. Pengajar dianjurkan menanyakan kebutuhan spesifik pada awal semester. Secara umum, PLD memfasilitasi pedoman pembelajaran per kelompok hambatan bagi yang membutuhkan.</p>',
                'rincian'     => '<h6 class="fw-bold text-primary mt-1">1. Tuna Rungu</h6>'
                    . '<ol type="a" class="mb-3">'
                    . '<li>Tempat duduk di baris depan dan dekat pengajar, posisi wajah pengajar menghadap mahasiswa saat berbicara.</li>'
                    . '<li>Satu pembicara setiap giliran. Atur diskusi agar tidak tumpang tindih.</li>'
                    . '<li>Instruksi penting ditulis singkat di papan. Eja istilah baru.</li>'
                    . '<li>Beri ringkasan poin utama setelah pertemuan atau sebelum kuis.</li>'
                    . '<li>Izinkan perekaman suara untuk keperluan belajar sesuai kebijakan kelas.</li>'
                    . '<li>Kurangi kebisingan kelas. Tutup pintu saat perkuliahan, matikan sumber bunyi yang tidak perlu.</li>'
                    . '<li>Konfirmasi pemahaman dengan pertanyaan singkat. Beri waktu tambahan jika diperlukan pada kuis atau tugas di kelas.</li>'
                    . '</ol>'
                    . '<h6 class="fw-bold text-primary">2. Tuna Daksa</h6>'
                    . '<ol type="a" class="mb-3">'
                    . '<li>Tata ruang memberi ruang gerak kursi roda atau alat bantu jalan. Sediakan jalur masuk yang lapang serta meja dengan ruang kaki yang cukup.</li>'
                    . '<li>Toleransi keterlambatan antarsesi bila perpindahan kelas memerlukan waktu lebih lama.</li>'
                    . '<li>Praktikum dan aktivitas lapangan diadaptasi. Jika lokasi tidak aksesibel, berikan tugas pengganti yang setara.</li>'
                    . '<li>Izinkan pencatatan menggunakan perangkat atau pendamping pencatat.</li>'
                    . '<li>Pada evaluasi, sediakan waktu tambahan, istirahat singkat bila perlu, atau opsi ujian lisan dan tugas rumah yang setara standar akademik.</li>'
                    . '<li>Letakkan bahan ajar dan alat praktik pada ketinggian yang mudah dijangkau.</li>'
                    . '</ol>'
                    . '<h6 class="fw-bold text-primary">3. Tuna Grahita</h6>'
                    . '<ol type="a" class="mb-0">'
                    . '<li>Jelaskan tujuan belajar di awal pertemuan. Gunakan instruksi langkah demi langkah.</li>'
                    . '<li>Pecah tugas besar menjadi beberapa tahapan dengan tenggat yang jelas.</li>'
                    . '<li>Berikan contoh pekerjaan yang sudah jadi sebagai acuan kualitas.</li>'
                    . '<li>Sediakan rubrik penilaian yang sederhana dan transparan sebelum tugas diberikan.</li>'
                    . '<li>Lakukan pengecekan pemahaman singkat di akhir sesi.</li>'
                    . '<li>Berikan waktu tambahan untuk kuis atau tugas bila dibutuhkan, serta kesempatan konsultasi terjadwal dengan durasi singkat dan rutin.</li>'
                    . '</ol>',
                'urutan'      => 3,
                'aktif'       => true,
            ],
            [
                'icon'        => 'bi-briefcase-fill',
                'judul'       => 'Layanan Pendampingan Magang dan KPM',
                'dasar_hukum' => 'Bab III.D · Pembelajaran di Masyarakat',
                'link'        => null,
                'deskripsi'   => '<p>Magang dan Kuliah Pengabdian Masyarakat (KPM) merupakan bagian penting dari pembelajaran di masyarakat. PLD UIS memastikan mahasiswa penyandang disabilitas dapat berpartisipasi penuh dengan dukungan realistis sesuai kondisi lapangan.</p>',
                'rincian'     => '<ol class="mb-0">'
                    . '<li class="mb-2">Mahasiswa penyandang disabilitas mengikuti Magang dan KPM secara penuh sebagaimana mahasiswa lain. Tidak ada dispensasi kegiatan, kecuali keputusan akademik yang telah ditetapkan.</li>'
                    . '<li class="mb-2">Penempatan tidak diarahkan ke lokasi khusus disabilitas. Penentuan lokasi mempertimbangkan daya dukung dan akses yang ramah bagi kebutuhan individual.</li>'
                    . '<li class="mb-2">PLD mendorong partisipasi Magang dan KPM dengan dukungan realistis sesuai kondisi lapangan.</li>'
                    . '<li class="mb-2">Pendampingan PLD berfokus pada komunikasi, koordinasi, pemantauan, dan evaluasi bersama panitia KPM.</li>'
                    . '<li class="mb-2">Intervensi dan bantuan personal hanya diberikan pada kasus khusus yang terukur dan terbatas.</li>'
                    . '<li class="mb-2">PLD menyelenggarakan <strong>FGD Orientasi Magang dan KPM</strong> bagi mahasiswa penyandang disabilitas untuk memetakan kebutuhan saat Magang dan KPM. Hasilnya ditindaklanjuti melalui rapat koordinasi dengan unit penyelenggara pengabdian.</li>'
                    . '<li>Koordinasi meliputi pemilihan lokasi berdasarkan aksesibilitas dan jarak, serta pengaturan komposisi kelompok agar tidak terjadi penumpukan mahasiswa penyandang disabilitas di satu lokasi.</li>'
                    . '</ol>',
                'urutan'      => 4,
                'aktif'       => true,
            ],
            [
                'icon'        => 'bi-award-fill',
                'judul'       => 'Layanan Wisuda',
                'dasar_hukum' => 'Bab III.E · Fasilitasi Tahap Akhir Studi',
                'link'        => null,
                'deskripsi'   => '<p>Pada tahap akhir studi, PLD UIS memfasilitasi kesiapan hingga pelaksanaan prosesi wisuda bagi mahasiswa penyandang disabilitas agar berlangsung aman, nyaman, bermartabat, dan setara.</p>',
                'rincian'     => '<ol class="mb-0">'
                    . '<li class="mb-2">Pendampingan administrasi dan konfirmasi kebutuhan akomodasi sejak awal pendaftaran wisuda.</li>'
                    . '<li>Akses khusus pada hari pelaksanaan, mencakup jalur masuk, posisi duduk, naik turun panggung, serta bantuan petugas di tingkat Universitas maupun Fakultas.</li>'
                    . '</ol>',
                'urutan'      => 5,
                'aktif'       => true,
            ],
        ];
    }

    /**
     * Pastikan 5 Layanan Pendidikan Inklusif tersedia di database.
     */
    public static function ensureDefaultLayanans(): void
    {
        try {
            Layanan::ensureColumns();
            if (Layanan::count() === 0) {
                foreach (static::officialDefaults() as $d) {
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
        $prodis = Layanan::orderBy('urutan')->orderBy('id')->get();

        return view('pages.layanan.index', compact('prodis'));
    }

    public function updateAll(Request $request): RedirectResponse
    {
        Layanan::ensureColumns();

        $request->validate([
            'prodis'                   => ['required', 'array', 'min:1'],
            'prodis.*.judul'           => ['required', 'string', 'max:255'],
            'prodis.*.icon'            => ['required', 'string', 'max:100'],
            'prodis.*.link'            => ['nullable', 'string', 'max:500'],
            'prodis.*.image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'prodis.*.galeri_images'   => ['nullable', 'array'],
            'prodis.*.galeri_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
        ], [
            'prodis.*.judul.required'         => 'Nama Layanan tidak boleh kosong.',
            'prodis.*.icon.required'          => 'Icon Layanan tidak boleh kosong.',
            'prodis.*.image.image'            => 'Thumbnail layanan harus berupa gambar.',
            'prodis.*.image.max'              => 'Ukuran thumbnail layanan maksimal 20 MB.',
            'prodis.*.galeri_images.*.image'  => 'Semua file galeri harus berupa gambar.',
            'prodis.*.galeri_images.*.max'    => 'Ukuran setiap foto galeri maksimal 20 MB.',
        ]);

        $submittedIds = [];
        $prodisInput = $request->input('prodis', []);

        foreach ($prodisInput as $index => $data) {
            $id = !empty($data['id']) ? $data['id'] : null;
            $existing = $id ? Layanan::find($id) : null;

            $linkValue = !empty(trim($data['link'] ?? '')) ? trim($data['link']) : null;
            if ($linkValue && !str_starts_with($linkValue, 'http://') && !str_starts_with($linkValue, 'https://') && !str_starts_with($linkValue, '/') && !str_starts_with($linkValue, '#')) {
                $linkValue = 'https://' . $linkValue;
            }

            // Kelola Thumbnail (image)
            $imagePath = $existing?->image;
            $removeImage = !empty($data['remove_image']);
            if (($removeImage || $request->hasFile("prodis.{$index}.image")) && $imagePath) {
                if (str_starts_with($imagePath, 'storage/')) {
                    Storage::disk('public')->delete(str_replace('storage/', '', $imagePath));
                }
                $imagePath = null;
            }
            if ($request->hasFile("prodis.{$index}.image")) {
                $path = $request->file("prodis.{$index}.image")->store('layanan', 'public');
                $imagePath = 'storage/' . $path;
            }

            // Kelola Galeri Foto
            $galeriPaths = is_array($existing?->galeri_images) ? $existing->galeri_images : [];
            $toRemove = $data['remove_galeri'] ?? [];
            if (!empty($toRemove) && is_array($toRemove)) {
                foreach ($toRemove as $rmPath) {
                    if (str_starts_with($rmPath, 'storage/')) {
                        Storage::disk('public')->delete(str_replace('storage/', '', $rmPath));
                    }
                }
                $galeriPaths = array_values(array_diff($galeriPaths, $toRemove));
            }
            if ($request->hasFile("prodis.{$index}.galeri_images")) {
                foreach ($request->file("prodis.{$index}.galeri_images") as $file) {
                    $path = $file->store('layanan/galeri', 'public');
                    $galeriPaths[] = 'storage/' . $path;
                }
            }

            $payload = [
                'icon'          => $data['icon'] ?? 'bi-person-raised-hand',
                'judul'         => $data['judul'],
                'dasar_hukum'   => $data['dasar_hukum'] ?? null,
                'link'          => $linkValue,
                'deskripsi'     => !empty($data['deskripsi']) ? $data['deskripsi'] : $data['judul'],
                'rincian'       => !empty($data['rincian']) ? $data['rincian'] : null,
                'image'         => $imagePath,
                'galeri_images' => !empty($galeriPaths) ? $galeriPaths : null,
                'urutan'        => $index + 1,
                'aktif'         => isset($data['aktif']) && $data['aktif'] == '1',
            ];

            if ($existing) {
                $existing->update($payload);
                $submittedIds[] = $existing->id;
            } else {
                $new = Layanan::create($payload);
                $submittedIds[] = $new->id;
            }
        }

        if (!empty($submittedIds)) {
            $deleted = Layanan::whereNotIn('id', $submittedIds)->get();
            foreach ($deleted as $del) {
                if ($del->image && str_starts_with($del->image, 'storage/')) {
                    Storage::disk('public')->delete(str_replace('storage/', '', $del->image));
                }
                if (is_array($del->galeri_images)) {
                    foreach ($del->galeri_images as $gImg) {
                        if (str_starts_with($gImg, 'storage/')) {
                            Storage::disk('public')->delete(str_replace('storage/', '', $gImg));
                        }
                    }
                }
                $del->delete();
            }
        }

        alert()->success('Berhasil!', 'Pengaturan Layanan Utama PLD berhasil disimpan.');

        return redirect()->route('layanan.index');
    }
}
