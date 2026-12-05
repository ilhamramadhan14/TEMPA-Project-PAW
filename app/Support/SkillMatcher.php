<?php
namespace App\Support;
class SkillMatcher
{
    /**
     * @param  array<int, mixed>  $skillPengguna  daftar keterampilan pengguna
     * @param  array<int, mixed>  $peranLowongan  daftar peran lowongan: [['nama' => ..., 'status' => 'Dibutuhkan|Terpenuhi'], ...]
     * @return array{skor: int, cocok: array<int, string>, belum: array<int, string>}
     */
    public static function analisis(array $skillPengguna, array $peranLowongan): array
    {
        $skill = [];
        foreach ($skillPengguna as $item) {
            $item = mb_strtolower(trim((string) $item));
            if ($item !== '') {
                $skill[] = $item;
            }
        }

        $peran = array_values(array_filter(
            $peranLowongan,
            fn ($p) => is_array($p) && trim((string) ($p['nama'] ?? '')) !== ''
        ));

        // Utamakan peran yang belum terpenuhi; kalau semuanya sudah terpenuhi, pakai semua peran.
        $dibutuhkan = array_values(array_filter(
            $peran,
            fn ($p) => ($p['status'] ?? 'Dibutuhkan') !== 'Terpenuhi'
        ));
        if ($dibutuhkan === []) {
            $dibutuhkan = $peran;
        }

        $cocok = [];
        $belum = [];

        foreach ($dibutuhkan as $p) {
            $nama = trim((string) $p['nama']);
            $namaKecil = mb_strtolower($nama);
            $ketemu = false;

            foreach ($skill as $s) {
                if (str_contains($namaKecil, $s) || str_contains($s, $namaKecil)) {
                    $ketemu = true;
                    break;
                }
            }

            if ($ketemu) {
                $cocok[] = $nama;
            } else {
                $belum[] = $nama;
            }
        }

        $total = count($dibutuhkan);
        $skor = ($skill !== [] && $total > 0)
            ? (int) round((count($cocok) / $total) * 100)
            : 0;

        return [
            'skor' => $skor,
            'cocok' => $cocok,
            'belum' => $belum,
        ];
    }
}
