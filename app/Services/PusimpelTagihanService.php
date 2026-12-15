<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

class PusimpelTagihanService
{
    public const BASE_URL = 'https://pusimpel.com/cek_tagihan/';

    /**
     * Look up customer water bills from Pusimpel by 5-digit suffix or 9-digit ID.
     *
     * @return array<string, mixed>
     */
    public function lookup(string $rawInput): array
    {
        $digits = preg_replace('/\D/', '', $rawInput) ?? '';

        if (! in_array(strlen($digits), [5, 9], true)) {
            return [
                'status' => 'invalid',
                'message' => 'Mohon masukkan 9 digit Nomor Sambungan lengkap atau 5 digit terakhir.',
            ];
        }

        try {
            if (strlen($digits) === 5) {
                return $this->lookupBySuffix($digits);
            }

            return $this->fetchBillDetail($digits);
        } catch (ConnectionException) {
            return [
                'status' => 'error',
                'message' => 'Koneksi ke server tagihan Pusimpel sedang mengalami gangguan. Silakan coba beberapa saat lagi.',
            ];
        }
    }

    /**
     * Resolve an encrypted selection token from a 5-digit suffix match list.
     *
     * @return array<string, mixed>
     */
    public function lookupByToken(string $token): array
    {
        try {
            $nosamb = Crypt::decryptString($token);
        } catch (DecryptException) {
            return [
                'status' => 'invalid',
                'message' => 'Pilihan pelanggan tidak valid. Silakan ulangi pencarian.',
            ];
        }

        return $this->lookup($nosamb);
    }

    /**
     * Search matching customers by the last 5 digits of their connection number.
     *
     * @return array<string, mixed>
     */
    private function lookupBySuffix(string $suffix): array
    {
        $response = Http::acceptJson()
            ->timeout(12)
            ->get(self::BASE_URL.'get_pelanggan.php', ['kriteria' => $suffix]);

        if (! $response->successful()) {
            return [
                'status' => 'error',
                'message' => 'Gagal menghubungi layanan pencarian pelanggan Pusimpel.',
            ];
        }

        $matches = $response->json();
        if (! is_array($matches) || count($matches) === 0) {
            return [
                'status' => 'not_found',
                'message' => "Data pelanggan dengan akhiran nomor {$suffix} tidak ditemukan.",
            ];
        }

        if (count($matches) === 1 && isset($matches[0]['nosamb'])) {
            return $this->fetchBillDetail((string) $matches[0]['nosamb']);
        }

        return [
            'status' => 'multiple',
            'message' => 'Ditemukan '.count($matches).' pelanggan dengan akhiran nomor tersebut. Pilih nama yang sesuai.',
            'matches' => array_values(array_map(function (array $row): array {
                $nosamb = (string) ($row['nosamb'] ?? '');

                return [
                    'nama' => trim((string) ($row['nama'] ?? '')),
                    'wilayah' => $this->resolveWilayah($nosamb),
                    'token' => Crypt::encryptString($nosamb),
                ];
            }, $matches)),
        ];
    }

    /**
     * Fetch full billing status and latest reading from Pusimpel for a 9-digit ID.
     *
     * @return array<string, mixed>
     */
    private function fetchBillDetail(string $nosamb): array
    {
        $response = Http::asForm()
            ->timeout(15)
            ->post(self::BASE_URL, ['nosamb' => $nosamb]);

        if (! $response->successful()) {
            return [
                'status' => 'error',
                'message' => 'Gagal mengambil detail tagihan dari server Pusimpel.',
            ];
        }

        $parsed = $this->parseBillHtml($response->body(), $nosamb);
        if ($parsed === null) {
            return [
                'status' => 'not_found',
                'message' => 'Nomor Sambungan tidak ditemukan pada sistem Pusimpel.',
            ];
        }

        $history = $this->fetchLatestAirHistory($nosamb);
        $pemakaian = '-';
        $periodeLabel = 'Pemakaian 1 bulan sebelumnya';

        if (count($parsed['unpaid_bills']) > 0) {
            $latestUnpaid = end($parsed['unpaid_bills']);
            $pemakaian = $latestUnpaid['pemakaian'] ?: '-';
            $periodeLabel = count($parsed['unpaid_bills']) > 1
                ? count($parsed['unpaid_bills']).' bulan belum lunas (terbaru: '.$latestUnpaid['periode'].')'
                : 'Pemakaian '.$latestUnpaid['periode'];
        } elseif ($history !== null) {
            $pemakaian = $history['pemakaian'];
            $periodeLabel = 'Pemakaian '.$history['periode'];
        }

        return [
            'status' => 'found',
            'source_url' => self::BASE_URL,
            'customer' => [
                'nama' => $parsed['customer']['nama'],
            ],
            'is_paid' => $parsed['is_paid'],
            'status_label' => $parsed['is_paid'] ? 'Sudah Lunas' : 'Belum Lunas',
            'total_amount' => $parsed['total_amount'],
            'total_formatted' => $parsed['total_formatted'],
            'pemakaian' => $pemakaian,
            'periode_label' => $periodeLabel,
        ];
    }

    /**
     * Parse customer info, summary total, and unpaid bill cards from Pusimpel HTML.
     *
     * @return array<string, mixed>|null
     */
    private function parseBillHtml(string $html, string $fallbackNosamb): ?array
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $previousErrors = libxml_use_internal_errors(true);
        $encoded = mb_encode_numericentity($html, [0x80, 0x10FFFF, 0, ~0], 'UTF-8');
        $dom->loadHTML('<?xml encoding="UTF-8">'.$encoded);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $xpath = new DOMXPath($dom);
        $errorNode = $xpath->query('//div['.$this->hasClass('error-message').']')->item(0);
        $errorText = $errorNode ? $this->cleanText($errorNode->textContent) : '';

        $infoNodes = $xpath->query('//div['.$this->hasClass('pelanggan-info').']//div['.$this->hasClass('info-row').']');
        if (! $infoNodes || $infoNodes->length === 0) {
            return null;
        }

        $info = [];
        foreach ($infoNodes as $row) {
            $labelNode = $xpath->query('.//strong', $row)->item(0);
            if (! $labelNode) {
                continue;
            }
            $label = strtolower(trim($this->cleanText($labelNode->textContent), " \t\n\r\0\x0B:"));
            $valueParts = [];
            foreach ($xpath->query('./span[not('.$this->hasClass('colon').')]', $row) as $span) {
                $valueParts[] = $this->cleanText($span->textContent);
            }
            $info[$label] = trim(implode(' ', array_filter($valueParts)));
        }

        $unpaidBills = [];
        $cardQuery = '//div['.$this->hasClass('bill-cards-container').']//div['.$this->hasClass('bill-card').' and not('.$this->hasClass('summary-card').')]';
        $cardNodes = $xpath->query($cardQuery);
        foreach ($cardNodes as $card) {
            if (! $card instanceof DOMElement) {
                continue;
            }
            $billNo = $this->cleanText($xpath->query('.//span['.$this->hasClass('bill-no').']', $card)->item(0)?->textContent ?? '');
            $monthNode = $xpath->query('.//*['.$this->hasClass('clickable-month').']', $card)->item(0)
                ?? $xpath->query('.//div['.$this->hasClass('bill-card-header').']//span[last()]', $card)->item(0);
            $periode = $this->cleanText($monthNode?->textContent ?? '');

            $details = [];
            foreach ($xpath->query('.//div['.$this->hasClass('bill-detail-row').']', $card) as $detailRow) {
                $key = strtolower($this->cleanText($xpath->query('./span[1]', $detailRow)->item(0)?->textContent ?? ''));
                $val = $this->cleanText($xpath->query('./strong[1]', $detailRow)->item(0)?->textContent ?? '');
                if ($key !== '') {
                    $details[$key] = $val;
                }
            }

            $cardTotal = $this->cleanText($xpath->query('.//*['.$this->hasClass('bill-total-amount').']', $card)->item(0)?->textContent ?? '');
            $unpaidBills[] = [
                'judul' => $billNo ?: 'Tagihan',
                'periode' => $periode !== '' ? $periode : '-',
                'stand' => $details['stan awal / akhir'] ?? '-',
                'pemakaian' => str_replace('m3', 'm³', $details['pemakaian air'] ?? '-'),
                'rekening_air' => $details['rekening air'] ?? ($details['nominal tagihan'] ?? '-'),
                'denda' => $details['denda keterlambatan'] ?? 'Rp 0',
                'total' => $cardTotal !== '' ? $cardTotal : '-',
            ];
        }

        $totalRaw = $info['total'] ?? 'Rp 0';
        $totalAmount = (int) preg_replace('/\D/', '', explode('(', $totalRaw)[0]);
        $isPaid = $totalAmount === 0 && count($unpaidBills) === 0;

        return [
            'customer' => [
                'nosamb' => $info['nosamb'] ?? $fallbackNosamb,
                'nama' => $info['nama'] ?? '-',
                'alamat' => $info['alamat'] ?? '-',
                'wilayah' => $info['wilayah'] ?? $this->resolveWilayah($info['nosamb'] ?? $fallbackNosamb),
                'golongan' => $info['gol'] ?? '-',
                'status_pelanggan' => $info['status'] ?? '-',
            ],
            'is_paid' => $isPaid,
            'status_message' => $isPaid
                ? ($errorText !== '' ? $errorText : 'Tagihan air sudah lunas.')
                : ($info['rekening air'] ?? 'Terdapat tagihan yang belum dibayar.'),
            'total_amount' => $totalAmount,
            'total_formatted' => 'Rp '.number_format($totalAmount, 0, ',', '.'),
            'periode_label' => $isPaid ? 'Tagihan Lunas' : 'Belum Lunas',
            'unpaid_bills' => $unpaidBills,
        ];
    }

    /**
     * Fetch the customer's latest paid water meter history entry from Pusimpel.
     *
     * @return array<string, string>|null
     */
    private function fetchLatestAirHistory(string $nosamb): ?array
    {
        try {
            $response = Http::acceptJson()
                ->timeout(8)
                ->get(self::BASE_URL.'get_history.php', ['nosamb' => $nosamb]);
        } catch (ConnectionException) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $rows = $response->json();
        if (! is_array($rows) || count($rows) === 0) {
            return null;
        }

        usort($rows, fn (array $a, array $b): int => strcmp((string) ($b['periode'] ?? ''), (string) ($a['periode'] ?? '')));
        $latest = $rows[0];

        $stanLalu = number_format((float) ($latest['stanlalu'] ?? 0), 0, ',', '.');
        $stanSkrg = number_format((float) ($latest['stanskrg'] ?? 0), 0, ',', '.');
        $kubik = number_format((float) ($latest['m3'] ?? 0), 0, ',', '.');
        $jumlah = 'Rp '.number_format((float) ($latest['jumlah'] ?? 0), 0, ',', '.');

        return [
            'periode' => $this->formatPeriode($latest['periode_iso_format'] ?? $latest['periode'] ?? ''),
            'stand' => "{$stanLalu} - {$stanSkrg}",
            'pemakaian' => "{$kubik} m³",
            'jumlah' => $jumlah,
            'tgl_bayar' => trim((string) ($latest['tglbayar'] ?? '')),
        ];
    }

    private function formatPeriode(string $value): string
    {
        $months = [
            '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
            '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
            '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
        ];

        if (preg_match('/^(\d{4})-(\d{2})/', $value, $m) || preg_match('/^(\d{4})(\d{2})$/', $value, $m)) {
            $label = $months[$m[2]] ?? $m[2];

            return "{$label} {$m[1]}";
        }

        return $value !== '' ? $value : '-';
    }

    private function resolveWilayah(string $nosamb): string
    {
        $prefix = substr($nosamb, 0, 2);

        return match (true) {
            in_array($prefix, ['01', '02', '03', '04'], true) => 'Tanjungpinang',
            $prefix === '05' => 'Cabang Kijang',
            in_array($prefix, ['06', '07', '08', '09'], true) => 'Cabang Tanjung Uban',
            default => 'Wilayah Tirta Kepri',
        };
    }

    private function hasClass(string $class): string
    {
        return "contains(concat(' ', normalize-space(@class), ' '), ' {$class} ')";
    }

    private function cleanText(string $text): string
    {
        $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/\s+/', ' ', $decoded));
    }
}
