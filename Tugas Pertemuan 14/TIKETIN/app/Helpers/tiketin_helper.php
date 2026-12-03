<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('current_user')) {
    function current_user(): ?array
    {
        $user = session('auth_user');
        return is_array($user) ? $user : null;
    }
}

if (! function_exists('is_role')) {
    function is_role(string|array $roles): bool
    {
        $user = current_user();
        if (! $user) {
            return false;
        }
        $allowed = is_array($roles) ? $roles : [$roles];
        return in_array($user['role'] ?? '', $allowed, true);
    }
}

if (! function_exists('status_badge_class')) {
    function status_badge_class(string $status): string
    {
        return match ($status) {
            'published', 'paid', 'valid' => 'bg-success-subtle text-success border border-success-subtle',
            'pending', 'draft'           => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'used'                       => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
            'cancelled', 'archived'      => 'bg-danger-subtle text-danger border border-danger-subtle',
            default                      => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        };
    }
}

if (! function_exists('generate_qr_svg')) {
    /**
     * Generates a deterministic 21x21 QR-style matrix SVG with three finder patterns
     * derived from the SHA-256 digest of the ticket code (no external CDN required).
     */
    function generate_qr_svg(string $payload, int $size = 168): string
    {
        $grid   = 21;
        $hash   = hash('sha256', $payload, true);
        $matrix = array_fill(0, $grid, array_fill(0, $grid, false));

        $drawFinder = static function (int $rowOffset, int $colOffset) use (&$matrix): void {
            for ($r = 0; $r < 7; $r++) {
                for ($c = 0; $c < 7; $c++) {
                    $outer = $r === 0 || $r === 6 || $c === 0 || $c === 6;
                    $inner = $r >= 2 && $r <= 4 && $c >= 2 && $c <= 4;
                    $matrix[$rowOffset + $r][$colOffset + $c] = $outer || $inner;
                }
            }
        };

        $drawFinder(0, 0);
        $drawFinder(0, $grid - 7);
        $drawFinder($grid - 7, 0);

        $isReserved = static function (int $r, int $c) use ($grid): bool {
            if ($r < 8 && $c < 8) {
                return true;
            }
            if ($r < 8 && $c >= $grid - 8) {
                return true;
            }
            if ($r >= $grid - 8 && $c < 8) {
                return true;
            }
            return $r === 6 || $c === 6;
        };

        $bitIdx = 0;
        for ($r = 0; $r < $grid; $r++) {
            for ($c = 0; $c < $grid; $c++) {
                if ($r === 6 || $c === 6) {
                    if (! ($r < 8 && ($c < 8 || $c >= $grid - 8)) && ! ($r >= $grid - 8 && $c < 8)) {
                        $matrix[$r][$c] = (($r + $c) % 2) === 0;
                    }
                    continue;
                }
                if ($isReserved($r, $c)) {
                    continue;
                }
                $byte = ord($hash[($bitIdx >> 3) % strlen($hash)]);
                $matrix[$r][$c] = (($byte >> ($bitIdx & 7)) & 1) === 1;
                $bitIdx++;
            }
        }

        $cell  = $size / ($grid + 2);
        $rects = '';
        for ($r = 0; $r < $grid; $r++) {
            for ($c = 0; $c < $grid; $c++) {
                if ($matrix[$r][$c]) {
                    $x = round(($c + 1) * $cell, 2);
                    $y = round(($r + 1) * $cell, 2);
                    $w = round($cell + 0.05, 2);
                    $rects .= '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $w . '" fill="#0f172a"/>';
                }
            }
        }

        $safeLabel = htmlspecialchars($payload, ENT_QUOTES, 'UTF-8');
        return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size . '" viewBox="0 0 ' . $size . ' ' . $size . '" role="img" aria-label="QR Code ' . $safeLabel . '">'
            . '<rect width="' . $size . '" height="' . $size . '" fill="#ffffff" rx="6"/>'
            . $rects
            . '</svg>';
    }
}
