<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use ZipArchive;

/**
 * Unduh laporan peminjaman sebagai file Excel (.xlsx).
 * Memakai filter yang sama dengan halaman laporan: ?dari=...&sampai=...&status=...
 * Tidak butuh library tambahan (hanya ekstensi PHP zip yang sudah aktif di Laragon).
 */
class LaporanExcelController extends Controller
{
    private const KOLOM = ['No', 'Kode', 'Peminjam', 'Username', 'Alat', 'Kategori', 'Jumlah', 'Tanggal pinjam', 'Jatuh tempo', 'Tanggal dikembalikan', 'Status', 'Keperluan'];
    private const LEBAR = [6, 12, 24, 16, 28, 20, 9, 16, 16, 22, 15, 40];

    public function __invoke(Request $request)
    {
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');
        $status = $request->query('status');

        $data = Peminjaman::with(['user', 'alat.kategori'])
            ->when($dari, fn ($q) => $q->whereDate('tanggal_pinjam', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal_pinjam', '<=', $sampai))
            ->when($status === 'terlambat', fn ($q) => $q->where('status', 'disetujui')->where('jatuh_tempo', '<', now()))
            ->when(in_array($status, ['menunggu', 'disetujui', 'dikembalikan', 'ditolak'], true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('tanggal_pinjam')->orderByDesc('id')
            ->get();

        $baris = [];
        foreach ($data as $i => $p) {
            $baris[] = [
                $i + 1,
                $p->kode,
                $p->user->name ?? 'Pengguna dihapus',
                $p->user->username ?? '',
                $p->alat->nama ?? 'Alat dihapus',
                $p->alat->kategori->nama ?? '',
                (int) $p->jumlah,
                $p->tanggal_pinjam?->format('d/m/Y') ?? '',
                $p->jatuh_tempo?->format('d/m/Y') ?? '',
                $p->dikembalikan_pada?->format('d/m/Y H:i') ?? '',
                $p->badge[0],
                $p->keperluan ?? '',
            ];
        }

        $periode = ($dari || $sampai)
            ? 'Periode: ' . ($dari ?: '...') . ' s/d ' . ($sampai ?: '...')
            : 'Periode: semua tanggal';
        $info = $periode . ' · Status: ' . ($status ?: 'semua') . ' · Dicetak ' . now()->format('d/m/Y H:i');
        $nama = 'laporan-peminjaman-' . now()->format('Ymd-His');

        if (! class_exists(ZipArchive::class)) {
            return $this->csv($nama, $baris);
        }

        $file = tempnam(sys_get_temp_dir(), 'xlsx');
        $this->tulisXlsx($file, $info, $baris);

        return response()->download($file, $nama . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /** Cadangan bila ekstensi zip tidak aktif: CSV yang bisa dibuka di Excel. */
    private function csv(string $nama, array $baris)
    {
        return response()->streamDownload(function () use ($baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, self::KOLOM, ';');
            foreach ($baris as $b) {
                fputcsv($out, $b, ';');
            }
            fclose($out);
        }, $nama . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function tulisXlsx(string $path, string $info, array $baris): void
    {
        $huruf = fn (int $i) => chr(65 + $i); // A..L
        $esc = fn ($v) => htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $teks = fn (string $ref, $v, int $s = 0) => '<c r="' . $ref . '" t="inlineStr" s="' . $s . '"><is><t xml:space="preserve">' . $esc($v) . '</t></is></c>';
        $akhir = $huruf(count(self::KOLOM) - 1);

        $cols = '';
        foreach (self::LEBAR as $i => $w) {
            $cols .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
        }

        $rows = '<row r="1" ht="26" customHeight="1">' . $teks('A1', 'Laporan Peminjaman Alat Multimedia', 2) . '</row>';
        $rows .= '<row r="2">' . $teks('A2', $info, 3) . '</row>';

        $r = 4;
        $head = '';
        foreach (self::KOLOM as $i => $k) {
            $head .= $teks($huruf($i) . $r, $k, 1);
        }
        $rows .= '<row r="' . $r . '" ht="22" customHeight="1">' . $head . '</row>';

        foreach ($baris as $b) {
            $r++;
            $sel = '';
            foreach ($b as $i => $v) {
                $ref = $huruf($i) . $r;
                $sel .= is_int($v) ? '<c r="' . $ref . '" s="4"><v>' . $v . '</v></c>' : $teks($ref, $v, 4);
            }
            $rows .= '<row r="' . $r . '">' . $sel . '</row>';
        }

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0" showGridLines="0"><pane ySplit="4" topLeftCell="A5" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<cols>' . $cols . '</cols>'
            . '<sheetData>' . $rows . '</sheetData>'
            . '<autoFilter ref="A4:' . $akhir . max(4, $r) . '"/>'
            . '<mergeCells count="2"><mergeCell ref="A1:' . $akhir . '1"/><mergeCell ref="A2:' . $akhir . '2"/></mergeCells>'
            . '</worksheet>';

        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="4">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="15"/><color rgb="FF1F3A8A"/><name val="Calibri"/></font>'
            . '<font><i/><sz val="10"/><color rgb="FF6B7694"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF2F5FD0"/><bgColor indexed="64"/></patternFill></fill></fills>'
            . '<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFE6EAF4"/></left><right style="thin"><color rgb="FFE6EAF4"/></right><top style="thin"><color rgb="FFE6EAF4"/></top><bottom style="thin"><color rgb="FFE6EAF4"/></bottom><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="5">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>');
        $zip->addFromString('_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');
        $zip->addFromString('xl/workbook.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Laporan" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>');
        $zip->addFromString('xl/styles.xml', $styles);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->close();
    }
}