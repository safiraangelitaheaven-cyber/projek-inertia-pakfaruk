<?php

namespace Tests\Feature;

use App\Models\DataRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_remains_available(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('RuangData')
            ->assertSee('Semua data rapi')
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false);
    }

    public function test_dashboard_shows_the_authenticated_users_record_count(): void
    {
        $user = User::factory()->create();
        $user->dataRecords()->create(['name' => 'Catatan dashboard']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total data Anda')
            ->assertSee('rd-summary-value">1</strong>', false);
    }

    public function test_authenticated_user_can_manage_own_data(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('data.index'))->assertOk()->assertSee('Belum ada data');
        $this->get(route('data.create'))->assertOk();

        $this->post(route('data.store'), [
            'name' => 'Catatan pertama',
            'description' => 'Deskripsi catatan',
        ])->assertRedirect(route('data.index'));

        $record = DataRecord::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertDatabaseHas('data_records', [
            'id' => $record->id,
            'user_id' => $user->id,
            'name' => 'Catatan pertama',
        ]);

        $this->get(route('data.index'))->assertOk()->assertSee('Catatan pertama');
        $this->get(route('data.show', $record))->assertOk()->assertSee('Deskripsi catatan');
        $this->get(route('data.edit', $record))->assertOk();

        $this->put(route('data.update', $record), [
            'name' => 'Catatan diperbarui',
            'description' => '',
        ])->assertRedirect(route('data.index'));

        $this->assertDatabaseHas('data_records', [
            'id' => $record->id,
            'name' => 'Catatan diperbarui',
            'description' => null,
        ]);

        $this->delete(route('data.destroy', $record))->assertRedirect(route('data.index'));
        $this->assertDatabaseMissing('data_records', ['id' => $record->id]);
    }

    public function test_users_cannot_access_another_users_data(): void
    {
        $owner = User::factory()->create();
        $record = $owner->dataRecords()->create(['name' => 'Pribadi']);
        $this->actingAs(User::factory()->create());

        $this->get(route('data.index'))->assertOk()->assertDontSee('Pribadi');
        $this->get(route('data.show', $record))->assertNotFound();
        $this->put(route('data.update', $record), [
            'name' => 'Diubah orang lain',
            'description' => null,
        ])->assertNotFound();
        $this->delete(route('data.destroy', $record))->assertNotFound();

        $this->assertDatabaseHas('data_records', [
            'id' => $record->id,
            'name' => 'Pribadi',
        ]);
    }

    public function test_data_pages_require_authentication(): void
    {
        $this->get(route('data.index'))->assertRedirect(route('login'));
    }
}
