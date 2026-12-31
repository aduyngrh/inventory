<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('barang.index'))->assertRedirect(route('login'));
    }

    public function test_dashboard_and_inventory_share_the_sidebar(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard'))->assertOk()
            ->assertSee('Menu utama')
            ->assertSee('Data Barang')
            ->assertSee('Segera hadir')
            ->assertDontSee('Buka Data Barang');
        $this->get(route('barang.index'))->assertOk()->assertSee('Menu utama')->assertSee('Barang Masuk');
    }

    public function test_user_can_add_search_and_edit_an_item(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('barang.index'))->assertOk()->assertSee('id="add-item-dialog"', false)
            ->assertDontSee('aria-label="Navigasi"', false);
        $this->get(route('barang.create'))->assertRedirect(route('barang.index', ['tambah' => 1]));

        $payload = ['sku' => 'atk-001', 'name' => 'Buku Tulis', 'unit' => 'pcs', 'minimum_stock' => 5];
        $this->post(route('barang.store'), $payload + ['new_category' => 'Alat Tulis'])
            ->assertRedirect(route('barang.index'));

        $item = Item::where('sku', 'ATK-001')->firstOrFail();
        $this->assertSame('Alat Tulis', $item->category->name);
        $this->get(route('barang.index', ['q' => 'atk-001']))->assertOk()
            ->assertSee('Tambah barang berhasil.')
            ->assertSee('data-open-item="edit-item-'.$item->id.'"', false)
            ->assertSee('Batal')
            ->assertSee('Buku Tulis');

        $list = route('barang.index', ['q' => 'atk-001']);
        $this->from($list)->put(route('barang.update', $item), [
            'name' => 'Nama sementara', '_edit_item' => $item->id,
        ])->assertRedirect($list)->assertSessionHasErrors('sku');
        $this->get($list)->assertOk()->assertSee('data-reopen', false)
            ->assertSee('value="Nama sementara"', false);
        $this->get(route('barang.index', ['q' => 'Sabun']))->assertOk()->assertDontSee('Buku Tulis');
        $this->get(route('barang.edit', $item))->assertOk()->assertSee('Buku Tulis');
        $this->get(route('barang.index'))->assertOk()->assertSee('delete-item-'.$item->id, false);

        $payload['name'] = 'Buku Catatan';
        $this->put(route('barang.update', $item), $payload + ['category_id' => $item->category_id, 'stock' => 99])
            ->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('items', ['id' => $item->id, 'name' => 'Buku Catatan', 'stock' => 0]);
    }

    public function test_items_are_displayed_under_their_categories_in_order(): void
    {
        $this->actingAs(User::factory()->create());
        $tools = Category::factory()->create(['name' => 'Peralatan']);
        $stationery = Category::factory()->create(['name' => 'Alat Tulis']);
        Item::factory()->create(['name' => 'Bor Listrik', 'category_id' => $tools->id]);
        Item::factory()->create(['name' => 'Spidol Merah', 'category_id' => $stationery->id]);

        $this->get(route('barang.index'))->assertOk()->assertDontSee('scope="rowgroup"', false)
            ->assertSeeInOrder(['Alat Tulis', 'Spidol Merah', 'Peralatan', 'Bor Listrik'], false);
    }

    public function test_user_can_delete_an_item_after_confirmation(): void
    {
        $this->actingAs(User::factory()->create());
        $item = Item::factory()->create();

        $this->delete(route('barang.destroy', $item))
            ->assertRedirect(route('barang.index'))
            ->assertSessionHas('status', 'Barang berhasil dihapus.');

        $this->assertModelMissing($item);
        $this->get(route('barang.index'))->assertOk()->assertSee('Barang berhasil dihapus.');
    }

    public function test_inventory_paginates_items_every_ten_rows(): void
    {
        $this->actingAs(User::factory()->create());
        $category = Category::factory()->create(['name' => 'Alat Tulis']);
        Item::factory()->count(11)->create(['category_id' => $category->id]);

        $first = $this->get(route('barang.index'))->assertOk();
        $first->assertSee('10 dari 11 barang');
        $this->assertSame(10, substr_count($first->getContent(), 'data-open-item="edit-item-'));
        $first->assertDontSee('Sebelumnya')->assertDontSee('Berikutnya');

        $second = $this->get(route('barang.index', ['page' => 2]))->assertOk();
        $second->assertSee('1 dari 11 barang');
        $this->assertSame(1, substr_count($second->getContent(), 'data-open-item="edit-item-'));
        $second->assertSee('aria-current="page">2', false);
    }

    public function test_duplicate_sku_and_negative_minimum_stock_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $category = Category::factory()->create();
        Item::factory()->create(['sku' => 'ATK-001', 'category_id' => $category->id]);

        $this->from(route('barang.index'))->post(route('barang.store'), [
            'sku' => 'atk-001', 'name' => 'Pensil', 'unit' => 'pcs',
            'category_id' => $category->id, 'minimum_stock' => -1,
        ])->assertRedirect(route('barang.index'))->assertSessionHasErrors(['sku', 'minimum_stock']);

        $this->get(route('barang.index'))->assertOk()
            ->assertSee('data-reopen', false)
            ->assertSee('value="Pensil"', false);

        $this->assertDatabaseCount('items', 1);
    }
}
