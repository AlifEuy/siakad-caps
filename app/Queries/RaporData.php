<?php

namespace App\Queries;

use App\Models\Absensi;
use App\Models\CatatanWali;
use App\Models\Ekskul;
use App\Models\Kenaikan;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\NilaiEkskul;
use App\Models\NilaiP5;
use App\Models\Pengaturan;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use Illuminate\Support\Carbon;

/**
 * Merakit seluruh komponen rapor normatif satu siswa.
 * Kunci 'keputusan' disiapkan untuk tiket 10 (status naik).
 */
class RaporData
{
    public function __construct(private AmpuanGuru $ampuan) {}

    public function untuk(Siswa $siswa, ?Rombel $rombel = null, ?TahunAjaran $periode = null): array
    {
        $siswa = clone $siswa;
        if ($rombel !== null) {
            $siswa->setRelation('rombel', $rombel);
        }
        $siswa->loadMissing(['rombel.tahunAjaran', 'rombel.wali', 'orangTua']);
        $rombel = $siswa->rombel;
        $tahun = $periode ?? $rombel->tahunAjaran->efektif();

        return [
            'siswa' => $siswa,
            'rombel' => $rombel,
            'tahun' => $tahun,
            'mapel' => $this->mapel($siswa, $rombel->id, $tahun->id, $rombel->tingkat),
            'p5' => $this->p5($siswa, $tahun->id),
            'ekskul' => $this->ekskul($siswa, $tahun->id),
            'presensi' => $this->presensi($siswa, $rombel->id, $tahun),
            'catatan' => CatatanWali::where('siswa_id', $siswa->id)->where('tahun_ajaran_id', $tahun->id)->first()?->teks,
            'keputusan' => $periode && $periode->semester !== TahunAjaran::SEMESTER_GENAP
                ? null : $this->keputusan($siswa, $rombel->tahunAjaran->identitas()->id, $periode !== null),
            'pengesahan' => $this->pengesahan($siswa),
        ];
    }

    /** @return list<array{mapel: Mapel, nilai: ?int, ambang: ?int, deskripsi: ?string}> */
    private function mapel(Siswa $siswa, int $rombelId, int $tahunId, int $tingkat): array
    {
        $mapelIds = $this->ampuan->mapelRombelIds($rombelId);

        if ($mapelIds === []) {
            return [];
        }

        $mapels = Mapel::whereIn('id', $mapelIds)->orderBy('nama')->get();
        $tpIds = Tp::whereIn('mapel_id', $mapelIds)->untukTingkat($tingkat)->pluck('id');
        $nilai = Nilai::whereIn('tp_id', $tpIds)->where('tahun_ajaran_id', $tahunId)->where('siswa_id', $siswa->id)->get()->groupBy('tp_id');
        $tpPerMapel = Tp::with('kktp')->whereIn('mapel_id', $mapelIds)->untukTingkat($tingkat)->orderBy('urutan')->get()->groupBy('mapel_id');

        return $mapels->map(function (Mapel $mapel) use ($nilai, $tpPerMapel) {
            $sumatif = collect();
            $ambang = collect();
            $deskripsi = collect();

            foreach ($tpPerMapel->get($mapel->id, collect()) as $tp) {
                if ($tp->kktp) {
                    $ambang->push($tp->kktp->ambang);
                }

                foreach ($nilai->get($tp->id, collect()) as $row) {
                    if ($row->sumatif !== null) {
                        $sumatif->push($row->sumatif);
                    }

                    if (trim((string) $row->deskripsi) !== '') {
                        $deskripsi->push(trim((string) $row->deskripsi));
                    }
                }
            }

            return [
                'mapel' => $mapel,
                'nilai' => $sumatif->isNotEmpty() ? (int) round($sumatif->avg()) : null,
                'ambang' => $ambang->isNotEmpty() ? (int) round($ambang->avg()) : null,
                'deskripsi' => $deskripsi->unique()->values()->join('; ') ?: null,
            ];
        })->all();
    }

    /** @return list<array{projek: ProjekP5, predikat: ?string, deskripsi: ?string}> */
    private function p5(Siswa $siswa, int $tahunId): array
    {
        $projeks = ProjekP5::where('tahun_ajaran_id', $tahunId)->orderBy('id')->get();
        $nilai = NilaiP5::whereIn('projek_id', $projeks->pluck('id'))->where('siswa_id', $siswa->id)->get()->keyBy('projek_id');

        return $projeks->map(fn (ProjekP5 $projek) => [
            'projek' => $projek,
            'predikat' => $nilai->get($projek->id)?->predikat,
            'deskripsi' => $nilai->get($projek->id)?->deskripsi,
        ])->all();
    }

    /** @return list<array{ekskul: Ekskul, predikat: ?string, deskripsi: ?string}> */
    private function ekskul(Siswa $siswa, int $tahunId): array
    {
        $nilai = NilaiEkskul::where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunId)
            ->where(function ($query) {
                $query->whereNotNull('predikat')
                    ->orWhere(fn ($query) => $query->whereNotNull('deskripsi')->where('deskripsi', '!=', ''));
            })
            ->get()
            ->keyBy('ekskul_id');

        $ekskuls = Ekskul::where(function ($query) use ($nilai) {
            $query->where('jenis', Ekskul::WAJIB)
                ->orWhereIn('id', $nilai->keys());
        })->orderByRaw("jenis = 'wajib' desc")->orderBy('nama')->get();

        return $ekskuls->map(fn (Ekskul $ekskul) => [
            'ekskul' => $ekskul,
            'predikat' => $nilai->get($ekskul->id)?->predikat,
            'deskripsi' => $nilai->get($ekskul->id)?->deskripsi,
        ])->all();
    }

    /** @return array{hadir: int, izin: int, sakit: int, alpa: int} */
    private function presensi(Siswa $siswa, int $rombelId, $tahun): array
    {
        $hitungan = Absensi::where('rombel_id', $rombelId)
            ->where('siswa_id', $siswa->id)
            ->whereBetween('tanggal', [$tahun->tanggal_mulai, $tahun->tanggal_selesai])
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return [
            'hadir' => (int) ($hitungan[Absensi::HADIR] ?? 0),
            'izin' => (int) ($hitungan[Absensi::IZIN] ?? 0),
            'sakit' => (int) ($hitungan[Absensi::SAKIT] ?? 0),
            'alpa' => (int) ($hitungan[Absensi::ALPA] ?? 0),
        ];
    }

    private function keputusan(Siswa $siswa, int $tahunId, bool $batasiTahun = false): ?string
    {
        $putusan = Kenaikan::with('tujuan')->where('siswa_id', $siswa->id)
            ->when($batasiTahun, fn ($query) => $query->where('tahun_ajaran_id', $tahunId))->latest('tahun_ajaran_id')->first();

        if (! $putusan) {
            return null;
        }

        return match ($putusan->keputusan) {
            Kenaikan::NAIK => $putusan->tujuan ? 'Naik ke kelas '.$putusan->tujuan->nama : 'Naik kelas',
            Kenaikan::TINGGAL => 'Tinggal di kelas '.$siswa->rombel->nama,
            Kenaikan::LULUS => 'Lulus',
            'pindah' => 'Pindah sekolah',
            'keluar' => 'Keluar',
            default => null,
        };
    }

    private function pengesahan(Siswa $siswa): array
    {
        $sekolah = Pengaturan::current();

        return [
            'tanggal' => Carbon::now()->locale('id')->isoFormat('D MMMM YYYY'),
            'kota' => $sekolah->kota,
            'sekolah' => $sekolah,
            'wali' => $siswa->rombel->wali,
            'nip_wali' => $siswa->rombel->wali?->nip,
            'kepala' => $sekolah->kepala_sekolah,
            'nip_kepala' => $sekolah->nip_kepala_sekolah,
            'ortu' => $siswa->orangTua,
        ];
    }
}
