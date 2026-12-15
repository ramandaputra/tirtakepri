<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CekTagihanLookupTest extends TestCase
{
    public function test_invalid_customer_number_length_returns_validation_error(): void
    {
        $response = $this->postJson(route('cek-tagihan.lookup'), [
            'nosamb' => '123',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('status', 'invalid');
    }

    public function test_five_digit_lookup_redacts_address_and_nosamb_and_allows_token_selection(): void
    {
        Http::fake([
            'https://pusimpel.com/cek_tagihan/get_pelanggan.php*' => Http::response([
                ['nosamb' => '013302891', 'nama' => 'BUBUN SU', 'alamat' => 'JL. TAMBAK NO.18'],
                ['nosamb' => '090802891', 'nama' => 'LIDYA LESTARI', 'alamat' => 'P TELAGA SURYA NO.G 57'],
            ], 200),
            'https://pusimpel.com/cek_tagihan/' => Http::response(<<<'HTML'
                <div class="result-table">
                    <div class="pelanggan-info">
                        <div class="info-row"><strong>Nosamb</strong><span class="colon">:</span><span>090802891</span></div>
                        <div class="info-row"><strong>Nama</strong><span class="colon">:</span><span>LIDYA LESTARI</span></div>
                        <div class="info-row"><strong>Alamat</strong><span class="colon">:</span><span>P TELAGA SURYA NO.G 57</span></div>
                        <div class="info-row total-row-info"><strong>Total</strong><span class="colon">:</span><span class="total-value">Rp 0</span></div>
                    </div>
                </div>
            HTML, 200),
            'https://pusimpel.com/cek_tagihan/get_history.php*' => Http::response([
                [
                    'periode' => '202611',
                    'stanlalu' => '138.000',
                    'stanskrg' => '171.000',
                    'm3' => '33.000',
                    'jumlah' => '186800.00',
                    'periode_iso_format' => '2026-11-01',
                ],
            ], 200),
        ]);

        $response = $this->postJson(route('cek-tagihan.lookup'), [
            'nosamb' => '02891',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'multiple')
            ->assertJsonPath('matches.0.nama', 'BUBUN SU')
            ->assertJsonPath('matches.0.wilayah', 'Tanjungpinang')
            ->assertJsonPath('matches.1.nama', 'LIDYA LESTARI')
            ->assertJsonPath('matches.1.wilayah', 'Cabang Tanjung Uban')
            ->assertJsonMissingPath('matches.0.alamat')
            ->assertJsonMissingPath('matches.0.nosamb')
            ->assertJsonMissingPath('matches.1.alamat')
            ->assertJsonMissingPath('matches.1.nosamb');

        $token = $response->json('matches.1.token');
        $this->assertNotEmpty($token);

        $detailResponse = $this->postJson(route('cek-tagihan.lookup'), [
            'token' => $token,
        ]);

        $detailResponse->assertOk()
            ->assertJsonPath('status', 'found')
            ->assertJsonPath('customer.nama', 'LIDYA LESTARI')
            ->assertJsonPath('pemakaian', '33 m³')
            ->assertJsonPath('total_formatted', 'Rp 0')
            ->assertJsonMissingPath('customer.alamat')
            ->assertJsonMissingPath('customer.nosamb')
            ->assertJsonMissingPath('stand_meter');
    }

    public function test_nine_digit_paid_lookup_returns_only_name_usage_and_total(): void
    {
        $html = <<<'HTML'
        <div class="result-table">
            <div class="pelanggan-info">
                <div class="info-row"><strong>Nosamb</strong><span class="colon">:</span><span>090802891</span></div>
                <div class="info-row"><strong>Nama</strong><span class="colon">:</span><span>LIDYA LESTARI</span></div>
                <div class="info-row"><strong>Alamat</strong><span class="colon">:</span><span>P TELAGA SURYA NO.G 57</span></div>
                <div class="info-row"><strong>Wilayah</strong><span class="colon">:</span><span>Cabang Tanjung Uban</span></div>
                <div class="info-row"><strong>Gol</strong><span class="colon">:</span><span>RT2 - RUMAH TANGGA 2</span></div>
                <div class="info-row"><strong>Status</strong><span class="colon">:</span><span class="badge-aktif">Aktif</span></div>
                <div class="info-row total-row-info"><strong>Total</strong><span class="colon">:</span><span class="total-value">Rp 0 <small>(Nihil)</small></span></div>
            </div>
            <div class="error-message">Tagihan air sudah lunas, terima kasih sudah membayar tepat waktu.</div>
        </div>
        HTML;

        Http::fake([
            'https://pusimpel.com/cek_tagihan/' => Http::response($html, 200),
            'https://pusimpel.com/cek_tagihan/get_history.php*' => Http::response([
                [
                    'periode' => '202611',
                    'stanlalu' => '138.000',
                    'stanskrg' => '171.000',
                    'm3' => '33.000',
                    'jumlah' => '186800.00',
                    'tglbayar' => '2026-12-14 10:04:12',
                    'periode_iso_format' => '2026-11-01',
                ],
            ], 200),
        ]);

        $response = $this->postJson(route('cek-tagihan.lookup'), [
            'nosamb' => '090802891',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'found')
            ->assertJsonPath('is_paid', true)
            ->assertJsonPath('status_label', 'Sudah Lunas')
            ->assertJsonPath('customer.nama', 'LIDYA LESTARI')
            ->assertJsonPath('pemakaian', '33 m³')
            ->assertJsonPath('total_formatted', 'Rp 0')
            ->assertJsonMissingPath('customer.alamat')
            ->assertJsonMissingPath('customer.nosamb')
            ->assertJsonMissingPath('customer.golongan')
            ->assertJsonMissingPath('customer.wilayah')
            ->assertJsonMissingPath('stand_meter')
            ->assertJsonMissingPath('unpaid_bills')
            ->assertJsonMissingPath('latest_history');
    }

    public function test_nine_digit_unpaid_lookup_returns_only_name_usage_and_total(): void
    {
        $html = <<<'HTML'
        <div class="result-table">
            <div class="pelanggan-info">
                <div class="info-row"><strong>Nosamb</strong><span class="colon">:</span><span>010200100</span></div>
                <div class="info-row"><strong>Nama</strong><span class="colon">:</span><span>HIWI RANA</span></div>
                <div class="info-row"><strong>Alamat</strong><span class="colon">:</span><span>JL. MERDEKA NO.3</span></div>
                <div class="info-row total-row-info"><strong>Total</strong><span class="colon">:</span><span class="total-value">Rp 110.000</span></div>
            </div>
            <div class="bill-cards-container">
                <div class="bill-card">
                    <div class="bill-card-header">
                        <span class="bill-no">Tagihan Air #1</span>
                        <span><a href="#" class="clickable-month">Nov 2026</a></span>
                    </div>
                    <div class="bill-card-body">
                        <div class="bill-detail-row"><span>Stan Awal / Akhir</span><strong>500 / 515</strong></div>
                        <div class="bill-detail-row"><span>Pemakaian Air</span><strong>15 m3</strong></div>
                        <div class="bill-detail-row"><span>Rekening Air</span><strong>Rp 100.000</strong></div>
                        <div class="bill-detail-row"><span>Denda Keterlambatan</span><strong>Rp 10.000</strong></div>
                    </div>
                    <div class="bill-card-footer">
                        <span>Total Tagihan</span>
                        <span class="bill-total-amount">Rp 110.000</span>
                    </div>
                </div>
            </div>
        </div>
        HTML;

        Http::fake([
            'https://pusimpel.com/cek_tagihan/' => Http::response($html, 200),
            'https://pusimpel.com/cek_tagihan/get_history.php*' => Http::response([], 200),
        ]);

        $response = $this->postJson(route('cek-tagihan.lookup'), [
            'nosamb' => '0102-00100',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'found')
            ->assertJsonPath('is_paid', false)
            ->assertJsonPath('status_label', 'Belum Lunas')
            ->assertJsonPath('customer.nama', 'HIWI RANA')
            ->assertJsonPath('total_formatted', 'Rp 110.000')
            ->assertJsonPath('pemakaian', '15 m³')
            ->assertJsonMissingPath('customer.alamat')
            ->assertJsonMissingPath('customer.nosamb')
            ->assertJsonMissingPath('stand_meter')
            ->assertJsonMissingPath('unpaid_bills');
    }

    public function test_unknown_customer_returns_404(): void
    {
        $html = '<div class="error-message">Nomor Sambungan tidak ditemukan.</div>';

        Http::fake([
            'https://pusimpel.com/cek_tagihan/' => Http::response($html, 200),
        ]);

        $response = $this->postJson(route('cek-tagihan.lookup'), [
            'nosamb' => '999999999',
        ]);

        $response->assertNotFound()
            ->assertJsonPath('status', 'not_found');
    }
}
