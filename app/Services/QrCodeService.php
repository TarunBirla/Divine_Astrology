<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Self-contained ISO/IEC 18004 QR Code Generator (ECC Level M, Byte mode, Versions 1-10).
 * Requires zero external Composer libraries or remote API calls.
 */
class QrCodeService
{
    /**
     * Version table for ECC Level M:
     * version => [byte_capacity, total_codewords, ec_per_block, group1_blocks, group1_data, group2_blocks, group2_data, alignment_centers]
     */
    private const VERSION_TABLE_M = [
        1 => [14, 26, 10, 1, 16, 0, 0, []],
        2 => [26, 44, 16, 1, 28, 0, 0, [6, 18]],
        3 => [42, 70, 26, 1, 44, 0, 0, [6, 22]],
        4 => [62, 100, 18, 2, 32, 0, 0, [6, 26]],
        5 => [84, 134, 24, 2, 43, 0, 0, [6, 30]],
        6 => [106, 172, 16, 4, 27, 0, 0, [6, 34]],
        7 => [122, 196, 18, 4, 31, 0, 0, [6, 22, 38]],
        8 => [152, 242, 22, 2, 38, 2, 39, [6, 24, 42]],
        9 => [180, 292, 22, 3, 36, 2, 37, [6, 26, 46]],
        10 => [213, 346, 26, 4, 43, 1, 44, [6, 28, 50]],
    ];

    /**
     * Generate a 2D boolean matrix (true = dark module, false = light module).
     *
     * @return array<int, array<int, bool>>
     */
    public function encodeMatrix(string $text): array
    {
        $bytes = array_values(unpack('C*', $text) ?: []);
        $len = count($bytes);

        if ($len === 0) {
            throw new InvalidArgumentException('QR payload cannot be empty.');
        }

        $version = $this->selectVersion($len);
        [$size, $matrix, $isFunction] = $this->initMatrix($version);

        $dataCodewords = $this->buildDataCodewords($bytes, $version);
        $fullCodewords = $this->interleaveBlocks($dataCodewords, $version);
        $allBits = $this->codewordsToBits($fullCodewords, $version);

        $this->placeFunctionPatterns($matrix, $isFunction, $version, $size);
        $this->placeDataBits($matrix, $isFunction, $allBits, $size);

        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        $bestMatrix = $matrix;

        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = $this->applyMask($matrix, $isFunction, $size, $mask);
            $this->drawFormatBits($candidate, $size, $mask);
            if ($version >= 7) {
                $this->drawVersionBits($candidate, $size, $version);
            }
            $penalty = $this->computePenaltyScore($candidate, $size);
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $candidate;
            }
        }

        return $bestMatrix;
    }

    /**
     * Render a crisp inline or downloadable SVG string.
     */
    public function toSvg(string $text, int $sizePx = 320, string $foreground = '#24142B', string $background = '#FFFFFF'): string
    {
        $matrix = $this->encodeMatrix($text);
        $modules = count($matrix);
        $quiet = 4;
        $total = $modules + ($quiet * 2);

        $pathParts = [];
        for ($y = 0; $y < $modules; $y++) {
            for ($x = 0; $x < $modules; $x++) {
                if ($matrix[$y][$x]) {
                    $mx = $x + $quiet;
                    $my = $y + $quiet;
                    $pathParts[] = "M{$mx},{$my}h1v1h-1z";
                }
            }
        }

        $path = implode('', $pathParts);

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %1$d %1$d" width="%2$d" height="%2$d" shape-rendering="crispEdges" role="img" aria-label="QR Code">'
            . '<rect width="%1$d" height="%1$d" fill="%3$s"/>'
            . '<path d="%4$s" fill="%5$s"/>'
            . '</svg>',
            $total,
            $sizePx,
            htmlspecialchars($background, ENT_QUOTES, 'UTF-8'),
            $path,
            htmlspecialchars($foreground, ENT_QUOTES, 'UTF-8')
        );
    }

    /**
     * Render a clean scannable PNG binary (defaults to 800x800 for crisp print/digital share).
     */
    public function toPng(string $text, int $targetSize = 800, array $fgRgb = [36, 20, 43], array $bgRgb = [255, 255, 255]): string
    {
        $matrix = $this->encodeMatrix($text);
        $modules = count($matrix);
        $quiet = 4;
        $total = $modules + ($quiet * 2);

        $scale = max(4, (int) floor($targetSize / $total));
        $qrWidth = $total * $scale;
        $margin = (int) floor(($targetSize - $qrWidth) / 2);
        $canvasSize = $qrWidth + ($margin * 2);

        $img = imagecreatetruecolor($canvasSize, $canvasSize);
        $bg = imagecolorallocate($img, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
        $fg = imagecolorallocate($img, $fgRgb[0], $fgRgb[1], $fgRgb[2]);
        imagefilledrectangle($img, 0, 0, $canvasSize - 1, $canvasSize - 1, $bg);

        for ($y = 0; $y < $modules; $y++) {
            for ($x = 0; $x < $modules; $x++) {
                if ($matrix[$y][$x]) {
                    $px = $margin + (($x + $quiet) * $scale);
                    $py = $margin + (($y + $quiet) * $scale);
                    imagefilledrectangle($img, $px, $py, $px + $scale - 1, $py + $scale - 1, $fg);
                }
            }
        }

        ob_start();
        imagepng($img, null, 6);
        $binary = (string) ob_get_clean();
        imagedestroy($img);

        return $binary;
    }

    private function selectVersion(int $byteLength): int
    {
        foreach (self::VERSION_TABLE_M as $ver => $meta) {
            if ($byteLength <= $meta[0]) {
                return $ver;
            }
        }

        throw new InvalidArgumentException('URL exceeds supported QR capacity (max 213 bytes).');
    }

    private function initMatrix(int $version): array
    {
        $size = 17 + (4 * $version);
        $matrix = array_fill(0, $size, array_fill(0, $size, false));
        $isFunction = array_fill(0, $size, array_fill(0, $size, false));

        return [$size, $matrix, $isFunction];
    }

    private function buildDataCodewords(array $bytes, int $version): array
    {
        $meta = self::VERSION_TABLE_M[$version];
        $dataCodewordCount = ($meta[3] * $meta[4]) + ($meta[5] * $meta[6]);
        $maxBits = $dataCodewordCount * 8;

        $bits = [];
        $pushBits = function (int $val, int $len) use (&$bits): void {
            for ($i = $len - 1; $i >= 0; $i--) {
                $bits[] = ($val >> $i) & 1;
            }
        };

        // Mode indicator: Byte mode (0100)
        $pushBits(0b0100, 4);
        // Character count indicator (8 bits for V1-9, 16 bits for V10)
        $pushBits(count($bytes), $version <= 9 ? 8 : 16);

        foreach ($bytes as $b) {
            $pushBits($b, 8);
        }

        // Terminator (up to 4 zeros)
        $terminator = min(4, $maxBits - count($bits));
        for ($i = 0; $i < $terminator; $i++) {
            $bits[] = 0;
        }

        // Byte align
        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        // Pad bytes alternating 0xEC, 0x11
        $padIndex = 0;
        while (count($bits) < $maxBits) {
            $pushBits($padIndex % 2 === 0 ? 0xEC : 0x11, 8);
            $padIndex++;
        }

        $codewords = [];
        for ($i = 0; $i < count($bits); $i += 8) {
            $val = 0;
            for ($j = 0; $j < 8; $j++) {
                $val = ($val << 1) | $bits[$i + $j];
            }
            $codewords[] = $val;
        }

        return $codewords;
    }

    private function interleaveBlocks(array $dataCodewords, int $version): array
    {
        $meta = self::VERSION_TABLE_M[$version];
        $ecCount = $meta[2];
        $g1Blocks = $meta[3];
        $g1Data = $meta[4];
        $g2Blocks = $meta[5];
        $g2Data = $meta[6];

        $genPoly = $this->rsGeneratorPoly($ecCount);
        $blocks = [];
        $ecBlocks = [];
        $offset = 0;

        for ($i = 0; $i < $g1Blocks; $i++) {
            $slice = array_slice($dataCodewords, $offset, $g1Data);
            $offset += $g1Data;
            $blocks[] = $slice;
            $ecBlocks[] = $this->rsComputeRemainder($slice, $genPoly);
        }

        for ($i = 0; $i < $g2Blocks; $i++) {
            $slice = array_slice($dataCodewords, $offset, $g2Data);
            $offset += $g2Data;
            $blocks[] = $slice;
            $ecBlocks[] = $this->rsComputeRemainder($slice, $genPoly);
        }

        $result = [];
        $maxDataLen = max($g1Data, $g2Data);
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($blocks as $block) {
                if (isset($block[$i])) {
                    $result[] = $block[$i];
                }
            }
        }

        for ($i = 0; $i < $ecCount; $i++) {
            foreach ($ecBlocks as $ec) {
                $result[] = $ec[$i];
            }
        }

        return $result;
    }

    private function rsGeneratorPoly(int $degree): array
    {
        $poly = [1];
        $root = 1;
        for ($i = 0; $i < $degree; $i++) {
            $next = array_fill(0, count($poly) + 1, 0);
            foreach ($poly as $idx => $coef) {
                $next[$idx] ^= $coef;
                $next[$idx + 1] ^= $this->gfMultiply($coef, $root);
            }
            $poly = $next;
            $root = $this->gfMultiply($root, 2);
        }

        return $poly;
    }

    private function rsComputeRemainder(array $data, array $genPoly): array
    {
        $ecLen = count($genPoly) - 1;
        $rem = array_fill(0, $ecLen, 0);

        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($rem);
            $rem[] = 0;
            for ($i = 0; $i < $ecLen; $i++) {
                $rem[$i] ^= $this->gfMultiply($genPoly[$i + 1], $factor);
            }
        }

        return $rem;
    }

    private function gfMultiply(int $x, int $y): int
    {
        $z = 0;
        for ($bit = 7; $bit >= 0; $bit--) {
            $z = ($z << 1) ^ (($z >> 7) * 0x11D);
            $z ^= (($y >> $bit) & 1) * $x;
        }

        return $z;
    }

    private function codewordsToBits(array $codewords, int $version): array
    {
        $bits = [];
        foreach ($codewords as $cw) {
            for ($i = 7; $i >= 0; $i--) {
                $bits[] = ($cw >> $i) & 1;
            }
        }

        // Standard remainder bits for versions 2-6
        $remBits = ($version >= 2 && $version <= 6) ? 7 : 0;
        for ($i = 0; $i < $remBits; $i++) {
            $bits[] = 0;
        }

        return $bits;
    }

    private function placeFunctionPatterns(array &$matrix, array &$isFunction, int $version, int $size): void
    {
        $setFunc = function (int $y, int $x, bool $dark) use (&$matrix, &$isFunction, $size): void {
            if ($x >= 0 && $x < $size && $y >= 0 && $y < $size) {
                $matrix[$y][$x] = $dark;
                $isFunction[$y][$x] = true;
            }
        };

        // 3 Finder Patterns + separators
        $drawFinder = function (int $topY, int $leftX) use ($setFunc): void {
            for ($dy = -1; $dy <= 7; $dy++) {
                for ($dx = -1; $dx <= 7; $dx++) {
                    $dist = max(abs($dx - 3), abs($dy - 3));
                    $dark = ($dist !== 2 && $dist !== 4);
                    $setFunc($topY + $dy, $leftX + $dx, $dark);
                }
            }
        };
        $drawFinder(0, 0);
        $drawFinder(0, $size - 7);
        $drawFinder($size - 7, 0);

        // Alignment patterns
        $centers = self::VERSION_TABLE_M[$version][7];
        $cnt = count($centers);
        for ($i = 0; $i < $cnt; $i++) {
            for ($j = 0; $j < $cnt; $j++) {
                if (($i === 0 && $j === 0) || ($i === 0 && $j === $cnt - 1) || ($i === $cnt - 1 && $j === 0)) {
                    continue;
                }
                $cy = $centers[$i];
                $cx = $centers[$j];
                for ($dy = -2; $dy <= 2; $dy++) {
                    for ($dx = -2; $dx <= 2; $dx++) {
                        $dark = (max(abs($dx), abs($dy)) !== 1);
                        $setFunc($cy + $dy, $cx + $dx, $dark);
                    }
                }
            }
        }

        // Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $dark = ($i % 2 === 0);
            if (! $isFunction[6][$i]) {
                $setFunc(6, $i, $dark);
            }
            if (! $isFunction[$i][6]) {
                $setFunc($i, 6, $dark);
            }
        }

        // Dark module
        $setFunc($size - 8, 8, true);

        // Reserve Format Info slots (filled later after masking)
        for ($i = 0; $i < 9; $i++) {
            if ($i !== 6) {
                $isFunction[8][$i] = true;
                $isFunction[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $isFunction[8][$size - 1 - $i] = true;
            if ($i < 7) {
                $isFunction[$size - 1 - $i][8] = true;
            }
        }

        // Reserve Version Info for V7-10
        if ($version >= 7) {
            for ($i = 0; $i < 6; $i++) {
                for ($j = 0; $j < 3; $j++) {
                    $isFunction[$i][$size - 11 + $j] = true;
                    $isFunction[$size - 11 + $j][$i] = true;
                }
            }
        }
    }

    private function placeDataBits(array &$matrix, array $isFunction, array $bits, int $size): void
    {
        $bitIdx = 0;
        $bitTotal = count($bits);

        for ($right = $size - 1; $right >= 1; $right -= 2) {
            if ($right === 6) {
                $right = 5;
            }
            for ($vert = 0; $vert < $size; $vert++) {
                $upward = (($right + 1) & 2) === 0;
                $y = $upward ? ($size - 1 - $vert) : $vert;
                for ($j = 0; $j < 2; $j++) {
                    $x = $right - $j;
                    if (! $isFunction[$y][$x] && $bitIdx < $bitTotal) {
                        $matrix[$y][$x] = ($bits[$bitIdx] === 1);
                        $bitIdx++;
                    }
                }
            }
        }
    }

    private function applyMask(array $matrix, array $isFunction, int $size, int $mask): array
    {
        $out = $matrix;
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if ($isFunction[$y][$x]) {
                    continue;
                }
                $invert = match ($mask) {
                    0 => (($x + $y) % 2) === 0,
                    1 => ($y % 2) === 0,
                    2 => ($x % 3) === 0,
                    3 => (($x + $y) % 3) === 0,
                    4 => ((intdiv($y, 2) + intdiv($x, 3)) % 2) === 0,
                    5 => (($x * $y) % 2) + (($x * $y) % 3) === 0,
                    6 => (((($x * $y) % 2) + (($x * $y) % 3)) % 2) === 0,
                    7 => (((($x + $y) % 2) + (($x * $y) % 3)) % 2) === 0,
                    default => false,
                };
                if ($invert) {
                    $out[$y][$x] = ! $out[$y][$x];
                }
            }
        }

        return $out;
    }

    private function drawFormatBits(array &$matrix, int $size, int $mask): void
    {
        // ECC Level M = 00
        $data = $mask & 0b111; // (0 << 3) | mask
        $rem = $data;
        for ($i = 0; $i < 10; $i++) {
            $rem = ($rem << 1) ^ (($rem >> 9) * 0x537);
        }
        $bits = (($data << 10) | $rem) ^ 0x5412;

        // First copy (around top-left finder: matrix[row][col])
        for ($i = 0; $i <= 5; $i++) {
            $matrix[$i][8] = (($bits >> $i) & 1) !== 0;
        }
        $matrix[7][8] = (($bits >> 6) & 1) !== 0;
        $matrix[8][8] = (($bits >> 7) & 1) !== 0;
        $matrix[8][7] = (($bits >> 8) & 1) !== 0;
        for ($i = 9; $i < 15; $i++) {
            $matrix[8][14 - $i] = (($bits >> $i) & 1) !== 0;
        }

        // Second copy (top-right horizontal + bottom-left vertical)
        for ($i = 0; $i < 8; $i++) {
            $matrix[8][$size - 1 - $i] = (($bits >> $i) & 1) !== 0;
        }
        for ($i = 8; $i < 15; $i++) {
            $matrix[$size - 15 + $i][8] = (($bits >> $i) & 1) !== 0;
        }
        $matrix[$size - 8][8] = true;
    }

    private function drawVersionBits(array &$matrix, int $size, int $version): void
    {
        $rem = $version;
        for ($i = 0; $i < 12; $i++) {
            $rem = ($rem << 1) ^ (($rem >> 11) * 0x1F25);
        }
        $bits = ($version << 12) | $rem;

        for ($i = 0; $i < 18; $i++) {
            $bit = (($bits >> $i) & 1) !== 0;
            $a = $size - 11 + ($i % 3);
            $b = intdiv($i, 3);
            $matrix[$a][$b] = $bit;
            $matrix[$b][$a] = $bit;
        }
    }

    private function computePenaltyScore(array $matrix, int $size): int
    {
        $score = 0;

        // Rule 1: 5+ consecutive same-color modules in rows/cols
        for ($y = 0; $y < $size; $y++) {
            $runColor = $matrix[$y][0];
            $runLen = 1;
            for ($x = 1; $x < $size; $x++) {
                if ($matrix[$y][$x] === $runColor) {
                    $runLen++;
                } else {
                    if ($runLen >= 5) {
                        $score += 3 + ($runLen - 5);
                    }
                    $runColor = $matrix[$y][$x];
                    $runLen = 1;
                }
            }
            if ($runLen >= 5) {
                $score += 3 + ($runLen - 5);
            }
        }
        for ($x = 0; $x < $size; $x++) {
            $runColor = $matrix[0][$x];
            $runLen = 1;
            for ($y = 1; $y < $size; $y++) {
                if ($matrix[$y][$x] === $runColor) {
                    $runLen++;
                } else {
                    if ($runLen >= 5) {
                        $score += 3 + ($runLen - 5);
                    }
                    $runColor = $matrix[$y][$x];
                    $runLen = 1;
                }
            }
            if ($runLen >= 5) {
                $score += 3 + ($runLen - 5);
            }
        }

        // Rule 2: 2x2 same-color blocks
        for ($y = 0; $y < $size - 1; $y++) {
            for ($x = 0; $x < $size - 1; $x++) {
                $c = $matrix[$y][$x];
                if ($c === $matrix[$y][$x + 1] && $c === $matrix[$y + 1][$x] && $c === $matrix[$y + 1][$x + 1]) {
                    $score += 3;
                }
            }
        }

        // Rule 3: 1:1:3:1:1 finder-like patterns
        $pattern = [true, false, true, true, true, false, true];
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x <= $size - 11; $x++) {
                $matchA = true;
                $matchB = true;
                for ($k = 0; $k < 7; $k++) {
                    if ($matrix[$y][$x + $k] !== $pattern[$k]) {
                        $matchA = false;
                    }
                    if ($matrix[$y][$x + 4 + $k] !== $pattern[$k]) {
                        $matchB = false;
                    }
                }
                if ($matchA && ! $matrix[$y][$x + 7] && ! $matrix[$y][$x + 8] && ! $matrix[$y][$x + 9] && ! $matrix[$y][$x + 10]) {
                    $score += 40;
                }
                if ($matchB && ! $matrix[$y][$x] && ! $matrix[$y][$x + 1] && ! $matrix[$y][$x + 2] && ! $matrix[$y][$x + 3]) {
                    $score += 40;
                }
            }
        }
        for ($x = 0; $x < $size; $x++) {
            for ($y = 0; $y <= $size - 11; $y++) {
                $matchA = true;
                $matchB = true;
                for ($k = 0; $k < 7; $k++) {
                    if ($matrix[$y + $k][$x] !== $pattern[$k]) {
                        $matchA = false;
                    }
                    if ($matrix[$y + 4 + $k][$x] !== $pattern[$k]) {
                        $matchB = false;
                    }
                }
                if ($matchA && ! $matrix[$y + 7][$x] && ! $matrix[$y + 8][$x] && ! $matrix[$y + 9][$x] && ! $matrix[$y + 10][$x]) {
                    $score += 40;
                }
                if ($matchB && ! $matrix[$y][$x] && ! $matrix[$y + 1][$x] && ! $matrix[$y + 2][$x] && ! $matrix[$y + 3][$x]) {
                    $score += 40;
                }
            }
        }

        // Rule 4: Dark module balance
        $darkCount = 0;
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if ($matrix[$y][$x]) {
                    $darkCount++;
                }
            }
        }
        $pct = ($darkCount * 100) / ($size * $size);
        $prev5 = abs((int) (floor($pct / 5) * 5) - 50) / 5;
        $next5 = abs((int) (ceil($pct / 5) * 5) - 50) / 5;
        $score += (int) min($prev5, $next5) * 10;

        return $score;
    }
}
