<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference_code' => 'MSG-2026-'.str_pad((string) fake()->unique()->numberBetween(100, 999), 3, '0', STR_PAD_LEFT),
            'source' => 'kontak',
            'sender_name' => fake()->name(),
            'customer_number' => '0104-'.fake()->numerify('######'),
            'phone' => '0812-'.fake()->numerify('####-####'),
            'category' => 'Pengaduan Gangguan / Kebocoran Pipa',
            'message' => fake()->sentence(12),
            'status' => 'Baru',
            'assigned_unit' => 'Tim Reaksi Cepat Distribusi',
            'admin_notes' => null,
            'handled_at' => null,
        ];
    }
}
