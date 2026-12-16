<?php

namespace App\Services;

class SimpleXlsxWriter
{
    public const STYLE_DEFAULT = 0;
    public const STYLE_TITLE = 1;
    public const STYLE_SUBTITLE = 2;
    public const STYLE_HEADER = 3;
    public const STYLE_TEXT_LEFT = 4;
    public const STYLE_TEXT_CENTER = 5;
    public const STYLE_TEXT_BOLD_LEFT = 6;
    public const STYLE_INT_RIGHT = 7;
    public const STYLE_DEC_RIGHT = 8;
    public const STYLE_INT_BOLD_RIGHT = 9;
    public const STYLE_TOTAL_CENTER = 10;
    public const STYLE_TOTAL_INT_RIGHT = 11;
    public const STYLE_TOTAL_DEC_RIGHT = 12;
    public const STYLE_INFO_LABEL = 13;
    public const STYLE_INFO_INT = 14;
    public const STYLE_TOTAL_RIGHT = 15;
    public const STYLE_TEXT_BOLD_CENTER = 16;
    public const STYLE_TEXT_WRAP_LEFT = 17;

    /**
     * Build an OOXML (.xlsx) binary string from rows, column widths, and optional merged ranges.
     *
     * Each row is an array of cell specs:
     *   ['v' => mixed, 's' => int styleId, 't' => 's'|'n' (optional), 'colspan' => int (optional)]
     */
    public static function build(array $rows, array $colWidths = [], string $sheetName = 'Laporan'): string
    {
        $sheetXml = self::buildSheetXml($rows, $colWidths);
        $files = [
            '[Content_Types].xml' => self::contentTypesXml(),
            '_rels/.rels' => self::rootRelsXml(),
            'xl/workbook.xml' => self::workbookXml($sheetName),
            'xl/_rels/workbook.xml.rels' => self::workbookRelsXml(),
            'xl/styles.xml' => self::stylesXml(),
            'xl/worksheets/sheet1.xml' => $sheetXml,
        ];

        return self::buildZip($files);
    }

    private static function buildSheetXml(array $rows, array $colWidths): string
    {
        $colsXml = '';
        if (!empty($colWidths)) {
            $colsXml .= '<cols>';
            foreach ($colWidths as $idx => $width) {
                $colNum = $idx + 1;
                $colsXml .= '<col min="' . $colNum . '" max="' . $colNum . '" width="' . $width . '" customWidth="1"/>';
            }
            $colsXml .= '</cols>';
        }

        $sheetData = '<sheetData>';
        $merges = [];
        $occupied = [];

        foreach ($rows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $maxLines = 1;
            foreach ($row as $cell) {
                $val = $cell['v'] ?? '';
                $rSpan = (int) ($cell['rowspan'] ?? 1);
                if ($rSpan === 1 && is_string($val) && str_contains($val, "\n")) {
                    $maxLines = max($maxLines, substr_count($val, "\n") + 1);
                }
            }

            $rowHeight = '';
            if (!empty($row) && isset($row[0]['s']) && $row[0]['s'] === self::STYLE_TITLE) {
                $rowHeight = ' ht="24" customHeight="1"';
            } elseif (!empty($row) && isset($row[0]['s']) && $row[0]['s'] === self::STYLE_HEADER) {
                $rowHeight = ' ht="24" customHeight="1"';
            } elseif ($maxLines > 1) {
                $ht = max(20, $maxLines * 14 + 6);
                $rowHeight = ' ht="' . $ht . '" customHeight="1"';
            }

            $rowCells = [];
            if (isset($occupied[$rowNum])) {
                foreach ($occupied[$rowNum] as $occCol => $occStyle) {
                    $occRef = self::colLetter($occCol) . $rowNum;
                    $rowCells[$occCol] = '<c r="' . $occRef . '" s="' . $occStyle . '"/>';
                }
            }

            $colIdx = 1;
            foreach ($row as $cell) {
                while (isset($occupied[$rowNum][$colIdx])) {
                    $colIdx++;
                }

                $val = $cell['v'] ?? '';
                $style = (int) ($cell['s'] ?? self::STYLE_DEFAULT);
                $colspan = max(1, (int) ($cell['colspan'] ?? 1));
                $rowspan = max(1, (int) ($cell['rowspan'] ?? 1));
                $type = $cell['t'] ?? (is_int($val) || is_float($val) ? 'n' : 's');

                $startRef = self::colLetter($colIdx) . $rowNum;
                $rowCells[$colIdx] = self::cellXml($startRef, $val, $style, $type);

                if ($colspan > 1 || $rowspan > 1) {
                    $endRef = self::colLetter($colIdx + $colspan - 1) . ($rowNum + $rowspan - 1);
                    $merges[] = $startRef . ':' . $endRef;
                    for ($dr = 0; $dr < $rowspan; $dr++) {
                        for ($dc = 0; $dc < $colspan; $dc++) {
                            if ($dr === 0 && $dc === 0) {
                                continue;
                            }
                            if ($dr === 0) {
                                $emptyRef = self::colLetter($colIdx + $dc) . $rowNum;
                                $rowCells[$colIdx + $dc] = '<c r="' . $emptyRef . '" s="' . $style . '"/>';
                            } else {
                                $occupied[$rowNum + $dr][$colIdx + $dc] = $style;
                            }
                        }
                    }
                }

                $colIdx += $colspan;
            }

            ksort($rowCells);
            $sheetData .= '<row r="' . $rowNum . '"' . $rowHeight . '>' . implode('', $rowCells) . '</row>';
        }
        $sheetData .= '</sheetData>';

        $mergeXml = '';
        if (!empty($merges)) {
            $mergeXml .= '<mergeCells count="' . count($merges) . '">';
            foreach ($merges as $ref) {
                $mergeXml .= '<mergeCell ref="' . $ref . '"/>';
            }
            $mergeXml .= '</mergeCells>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="18"/>'
            . $colsXml
            . $sheetData
            . $mergeXml
            . '<pageMargins left="0.25" right="0.25" top="0.3" bottom="0.3" header="0.15" footer="0.15"/>'
            . '<pageSetup paperSize="11" orientation="portrait" fitToWidth="1" fitToHeight="0"/>'
            . '</worksheet>';
    }

    private static function cellXml(string $ref, mixed $val, int $style, string $type): string
    {
        if ($type === 'n' && is_numeric($val)) {
            return '<c r="' . $ref . '" s="' . $style . '"><v>' . $val . '</v></c>';
        }

        $escaped = htmlspecialchars((string) $val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        // Preserve leading/trailing spaces if any
        $spaceAttr = (str_starts_with($escaped, ' ') || str_ends_with($escaped, ' ')) ? ' xml:space="preserve"' : '';

        return '<c r="' . $ref . '" t="inlineStr" s="' . $style . '"><is><t' . $spaceAttr . '>' . $escaped . '</t></is></c>';
    }

    private static function colLetter(int $col): string
    {
        $letter = '';
        while ($col > 0) {
            $mod = ($col - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $col = intdiv($col - 1, 26);
        }
        return $letter;
    }

    private static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    private static function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private static function workbookXml(string $sheetName): string
    {
        $safe = htmlspecialchars(mb_substr($sheetName, 0, 31), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $safe . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    private static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="2">'
            . '<numFmt numFmtId="164" formatCode="#,##0"/>'
            . '<numFmt numFmtId="165" formatCode="#,##0.00"/>'
            . '</numFmts>'
            . '<fonts count="5">'
            . '<font><sz val="10"/><color rgb="FF111111"/><name val="Arial"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Arial"/></font>'
            . '<font><b/><sz val="14"/><color rgb="FF0F4229"/><name val="Arial"/></font>'
            . '<font><sz val="10"/><color rgb="FF555555"/><name val="Arial"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF0F4229"/><name val="Arial"/></font>'
            . '</fonts>'
            . '<fills count="5">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF348E38"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE8F5E9"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF3F7F3"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="3">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FF999999"/></left>'
            . '<right style="thin"><color rgb="FF999999"/></right>'
            . '<top style="thin"><color rgb="FF999999"/></top>'
            . '<bottom style="thin"><color rgb="FF999999"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '<border>'
            . '<left style="thin"><color rgb="FF2C6B2F"/></left>'
            . '<right style="thin"><color rgb="FF2C6B2F"/></right>'
            . '<top style="thin"><color rgb="FF2C6B2F"/></top>'
            . '<bottom style="thin"><color rgb="FF2C6B2F"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="18">'
            // 0: default
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            // 1: title
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            // 2: subtitle
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            // 3: table header
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            // 4: text left
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 5: text center
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 6: text bold left
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 7: int right
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 8: dec right
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 9: int bold right
            . '<xf numFmtId="164" fontId="4" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 10: total label center
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 11: total int right
            . '<xf numFmtId="164" fontId="4" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 12: total dec right
            . '<xf numFmtId="165" fontId="4" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 13: info label
            . '<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 14: info int
            . '<xf numFmtId="164" fontId="4" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 15: total label right
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 16: text bold center
            . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 17: text wrapped left
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    /**
     * Build a minimal uncompressed (method 0 / STORE) ZIP binary string in pure PHP.
     */
    private static function buildZip(array $files): string
    {
        $dataSection = '';
        $centralDir = '';
        $offset = 0;

        $dt = getdate();
        $dosTime = (($dt['hours'] << 11) | ($dt['minutes'] << 5) | ($dt['seconds'] >> 1));
        $dosDate = ((($dt['year'] - 1980) << 9) | ($dt['mon'] << 5) | $dt['mday']);

        foreach ($files as $name => $content) {
            $nameLen = strlen($name);
            $size = strlen($content);
            $crc = crc32($content);

            // Local file header (30 bytes + filename)
            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034b50, // signature
                20,         // version needed to extract
                0,          // general purpose bit flag
                0,          // compression method (0 = store)
                $dosTime,
                $dosDate,
                $crc,
                $size,      // compressed size
                $size,      // uncompressed size
                $nameLen,
                0           // extra field length
            ) . $name;

            $dataSection .= $localHeader . $content;

            // Central directory header (46 bytes + filename)
            $centralDir .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50, // signature
                20,         // version made by
                20,         // version needed
                0,          // flags
                0,          // method (store)
                $dosTime,
                $dosDate,
                $crc,
                $size,
                $size,
                $nameLen,
                0,          // extra length
                0,          // comment length
                0,          // disk number start
                0,          // internal attributes
                0,          // external attributes
                $offset     // relative offset of local header
            ) . $name;

            $offset += strlen($localHeader) + $size;
        }

        $count = count($files);
        $cdSize = strlen($centralDir);

        // End of central directory record (22 bytes)
        $eocd = pack(
            'VvvvvVVv',
            0x06054b50,
            0,          // disk number
            0,          // disk with central dir
            $count,     // entries on this disk
            $count,     // total entries
            $cdSize,
            $offset,    // offset of start of central directory
            0           // comment length
        );

        return $dataSection . $centralDir . $eocd;
    }
}
