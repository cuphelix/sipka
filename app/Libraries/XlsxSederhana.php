<?php

namespace App\Libraries;

use ZipArchive;

/**
 * Pembuat berkas Excel (.xlsx) sederhana tanpa pustaka tambahan.
 * Mendukung satu lembar kerja, baris judul tebal, garis tabel, dan lebar kolom.
 */
class XlsxSederhana
{
    /**
     * @param array $baris      Semua baris (judul + tabel)
     * @param int   $barisTabel Indeks baris tempat kepala tabel dimulai
     * @param array $lebar      Lebar tiap kolom
     */
    public function buat(array $baris, int $barisTabel, array $lebar): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive();
        $zip->open($tmp, ZipArchive::OVERWRITE);

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Laporan" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        // Gaya: 0 biasa, 1 tebal, 2 kepala tabel (tebal, abu, garis), 3 isi tabel (garis, rata atas, teks turun baris)
        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FFE7EBF0"/></patternFill></fill></fills><borders count="2"><border/><border><left style="thin"/><right style="thin"/><top style="thin"/><bottom style="thin"/></border></borders><cellStyleXfs count="1"><xf/></cellStyleXfs><cellXfs count="4"><xf/><xf fontId="1" applyFont="1"/><xf fontId="1" fillId="2" borderId="1" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center"/></xf><xf borderId="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf></cellXfs></styleSheet>');

        $kolom = '';
        foreach ($lebar as $i => $w) {
            $kolom .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
        }
        $isi = '';
        foreach ($baris as $r => $sel) {
            $isi .= '<row r="' . ($r + 1) . '">';
            foreach (array_values($sel) as $c => $nilai) {
                $gaya = $r < $barisTabel ? ($r < 2 ? 1 : 0) : ($r === $barisTabel ? 2 : 3);
                $ref  = $this->namaKolom($c) . ($r + 1);
                if (is_int($nilai) || is_float($nilai)) {
                    $isi .= '<c r="' . $ref . '" s="' . $gaya . '"><v>' . $nilai . '</v></c>';
                } else {
                    $isi .= '<c r="' . $ref . '" s="' . $gaya . '" t="inlineStr"><is><t xml:space="preserve">' . htmlspecialchars((string) $nilai, ENT_XML1) . '</t></is></c>';
                }
            }
            $isi .= '</row>';
        }
        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetPr><pageSetUpPr fitToPage="1"/></sheetPr><cols>' . $kolom . '</cols><sheetData>' . $isi . '</sheetData><pageMargins left="0.5" right="0.5" top="0.6" bottom="0.6" header="0.3" footer="0.3"/><pageSetup paperSize="9" orientation="landscape" fitToWidth="1" fitToHeight="0"/></worksheet>');
        $zip->close();

        $hasil = file_get_contents($tmp);
        unlink($tmp);

        return $hasil;
    }

    private function namaKolom(int $i): string
    {
        $nama = '';
        for ($i++; $i > 0; $i = intdiv($i - 1, 26)) {
            $nama = chr(65 + ($i - 1) % 26) . $nama;
        }

        return $nama;
    }
}
