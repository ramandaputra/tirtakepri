<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Database\Seeders\ContactMessageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPesanMasukTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_pesan_masuk_or_update_messages(): void
    {
        $message = ContactMessage::factory()->create();

        $this->get(route('admin.pesan-masuk.index'))
            ->assertRedirect(route('login'));

        $this->put(route('admin.pesan-masuk.update', $message), [
            'status' => 'Diproses',
            'assigned_unit' => 'Tim Reaksi Cepat Distribusi',
            'admin_notes' => 'Diproses',
        ])->assertRedirect(route('login'));

        $this->delete(route('admin.pesan-masuk.destroy', $message))
            ->assertRedirect(route('login'));

        $this->delete(route('admin.pesan-masuk.clear'))
            ->assertRedirect(route('login'));
    }

    public function test_public_visitors_can_submit_contact_and_landing_forms_to_inbox(): void
    {
        $kontakResponse = $this->postJson(route('contact-messages.store'), [
            'source' => 'kontak',
            'sender_name' => 'Rizky Pratama',
            'customer_number' => '0104-008812',
            'phone' => '0812-8800-4455',
            'category' => 'Pengaduan Gangguan / Kebocoran Pipa',
            'message' => 'Pipa cabang bocor di Jl. Ahmad Yani No. 22 Tanjungpinang.',
        ]);

        $kontakResponse->assertCreated()
            ->assertJsonStructure(['message', 'reference_code']);

        $berandaResponse = $this->post(route('contact-messages.store'), [
            'source' => 'beranda',
            'sender_name' => 'Nadia Putri',
            'customer_number' => '',
            'category' => 'Pendaftaran Pasang Baru',
            'message' => 'Mohon survei pemasangan baru di Batu 9.',
        ]);

        $berandaResponse->assertRedirect()
            ->assertSessionHas('contact_status');

        $this->assertDatabaseHas('contact_messages', [
            'sender_name' => 'Rizky Pratama',
            'customer_number' => '0104-008812',
            'phone' => '0812-8800-4455',
            'status' => 'Baru',
            'assigned_unit' => 'Tim Reaksi Cepat Distribusi',
        ]);

        $this->assertDatabaseHas('contact_messages', [
            'sender_name' => 'Nadia Putri',
            'source' => 'beranda',
            'status' => 'Baru',
            'assigned_unit' => 'Bagian Pelayanan Pelanggan',
        ]);
    }

    public function test_public_contact_submission_validates_required_fields(): void
    {
        $this->postJson(route('contact-messages.store'), [
            'source' => 'kontak',
            'sender_name' => '',
            'phone' => '',
            'category' => '',
            'message' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['sender_name', 'phone', 'category', 'message']);
    }

    public function test_admin_can_view_seeded_messages_and_unread_badge_in_sidebar(): void
    {
        $this->seed(ContactMessageSeeder::class);
        $admin = User::factory()->create();

        $this->actingAs($admin)->get(route('admin.pesan-masuk.index'))
            ->assertOk()
            ->assertViewIs('admin.pesan-masuk')
            ->assertSee('Pesan Masuk Formulir Kontak')
            ->assertSee('Hendro Saputra')
            ->assertSee('Siti Rahmawati')
            ->assertSee('Budi Santoso')
            ->assertSee('CV Mitra Karya')
            ->assertSee('Dewi Lestari')
            ->assertSee('Semua (5)')
            ->assertSee('Baru (2)')
            ->assertSee('Diproses (2)')
            ->assertSee('Selesai (1)')
            ->assertSee('2 Pesan Baru')
            ->assertSee(route('admin.beranda.edit'), false)
            ->assertSee(route('admin.header-footer.edit'), false);
    }

    public function test_admin_can_update_message_status_unit_and_notes_with_json_and_redirect(): void
    {
        $this->seed(ContactMessageSeeder::class);
        $admin = User::factory()->create();
        $message = ContactMessage::query()->where('reference_code', 'MSG-2026-041')->firstOrFail();

        $jsonResponse = $this->actingAs($admin)->putJson(route('admin.pesan-masuk.update', $message), [
            'status' => 'Diproses',
            'assigned_unit' => 'Subbagian Hubungan Langganan',
            'admin_notes' => 'Petugas teknis sedang meluncur ke lokasi Jl. D.I. Panjaitan KM 8.',
        ]);

        $jsonResponse->assertOk()
            ->assertJsonPath('item.status', 'Diproses')
            ->assertJsonPath('counts.Baru', 1)
            ->assertJsonPath('counts.Diproses', 3);

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'status' => 'Diproses',
            'assigned_unit' => 'Subbagian Hubungan Langganan',
            'admin_notes' => 'Petugas teknis sedang meluncur ke lokasi Jl. D.I. Panjaitan KM 8.',
        ]);

        $second = ContactMessage::query()->where('reference_code', 'MSG-2026-040')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.pesan-masuk.update', $second), [
            'status' => 'Selesai',
            'assigned_unit' => 'Bagian Pelayanan Pelanggan',
            'admin_notes' => 'Jadwal survei sudah dikonfirmasi via telepon.',
        ])->assertRedirect(route('admin.pesan-masuk.index', ['pesan' => $second->id]));

        $this->actingAs($admin)->get(route('admin.pesan-masuk.index'))
            ->assertOk()
            ->assertSee('0 Pesan Baru')
            ->assertSee('Baru (0)')
            ->assertSee('Diproses (3)')
            ->assertSee('Selesai (2)');
    }

    public function test_admin_message_update_validates_status_and_unit(): void
    {
        $message = ContactMessage::factory()->create();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.pesan-masuk.index'))
            ->put(route('admin.pesan-masuk.update', $message), [
                'status' => 'Dihapus',
                'assigned_unit' => 'Unit Tidak Dikenal',
            ])
            ->assertRedirect(route('admin.pesan-masuk.index'))
            ->assertSessionHasErrors(['status', 'assigned_unit']);
    }

    public function test_admin_can_delete_single_message_or_clear_all_inbox_messages(): void
    {
        $this->seed(ContactMessageSeeder::class);
        $admin = User::factory()->create();
        $first = ContactMessage::query()->where('reference_code', 'MSG-2026-041')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.pesan-masuk.destroy', $first))
            ->assertRedirect(route('admin.pesan-masuk.index'))
            ->assertSessionHas('status', 'Pesan MSG-2026-041 berhasil dihapus.');

        $this->assertDatabaseMissing('contact_messages', ['id' => $first->id]);
        $this->assertSame(4, ContactMessage::query()->count());

        $this->actingAs($admin)
            ->delete(route('admin.pesan-masuk.clear'))
            ->assertRedirect(route('admin.pesan-masuk.index'))
            ->assertSessionHas('status', 'Seluruh pesan masuk berhasil dikosongkan.');

        $this->assertDatabaseCount('contact_messages', 0);

        $this->actingAs($admin)
            ->get(route('admin.pesan-masuk.index'))
            ->assertOk()
            ->assertSee('Semua (0)')
            ->assertSee('0 Pesan Baru')
            ->assertSee('Belum ada pesan masuk dari formulir kontak.')
            ->assertDontSee('id="clear-pesan-masuk-form"', false);
    }
}
