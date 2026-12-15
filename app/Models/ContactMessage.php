<?php

namespace App\Models;

use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    public const STATUSES = ['Baru', 'Diproses', 'Selesai'];

    /**
     * @var list<string>
     */
    public const UNITS = [
        'Tim Reaksi Cepat Distribusi',
        'Bagian Pelayanan Pelanggan',
        'Subbagian Hubungan Langganan',
        'Humas & Tata Usaha',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference_code',
        'source',
        'sender_name',
        'customer_number',
        'phone',
        'category',
        'message',
        'status',
        'assigned_unit',
        'admin_notes',
        'handled_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'handled_at' => 'datetime',
        ];
    }

    /**
     * Count unread ('Baru') messages when the table exists.
     */
    public static function unreadCount(): int
    {
        if (! Schema::hasTable((new self)->getTable())) {
            return 0;
        }

        return self::query()->where('status', 'Baru')->count();
    }

    /**
     * Generate the next unique reference code in MSG-YYYY-NNN format.
     */
    public static function nextReferenceCode(): string
    {
        $year = now()->format('Y');
        $prefix = "MSG-{$year}-";
        $maxSeq = 0;

        foreach (self::query()->where('reference_code', 'like', "{$prefix}%")->pluck('reference_code') as $code) {
            $suffix = (int) substr((string) $code, strlen($prefix));
            if ($suffix > $maxSeq) {
                $maxSeq = $suffix;
            }
        }

        return $prefix.str_pad((string) ($maxSeq + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Infer the default responsible unit based on inquiry category.
     */
    public static function defaultUnitForCategory(string $category): string
    {
        $normalized = strtolower($category);

        if (str_contains($normalized, 'pasang') || str_contains($normalized, 'sambungan')) {
            return 'Bagian Pelayanan Pelanggan';
        }

        if (str_contains($normalized, 'tagihan') || str_contains($normalized, 'meter') || str_contains($normalized, 'tarif')) {
            return 'Subbagian Hubungan Langganan';
        }

        if (str_contains($normalized, 'informasi') || str_contains($normalized, 'kerja sama')) {
            return 'Humas & Tata Usaha';
        }

        return 'Tim Reaksi Cepat Distribusi';
    }
}
