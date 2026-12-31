<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->limit(150, '')->toString());
        $items = Item::with('category')
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->whereLike('name', "%{$search}%")
                ->orWhereLike('sku', "%{$search}%")))
            ->orderBy(Category::select('name')->whereColumn('categories.id', 'items.category_id'))
            ->orderBy('category_id')->orderBy('name')->orderBy('id')->paginate(10)->appends(['q' => $search]);

        return view('inventory', [
            'items' => $items,
            'search' => $search,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): RedirectResponse
    {
        return to_route('barang.index', ['tambah' => 1]);
    }

    public function edit(Item $item): View
    {
        return view('inventory', ['item' => $item, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(SaveItemRequest $request): RedirectResponse
    {
        return $this->update($request, new Item);
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();

        return to_route('barang.index')->with('status', 'Barang berhasil dihapus.');
    }

    public function update(SaveItemRequest $request, Item $item): RedirectResponse
    {
        $isEdit = $item->exists;
        $data = $request->validated();

        DB::transaction(function () use ($item, $data): void {
            if (! empty($data['new_category']) || ($data['new_category'] ?? null) === '0') {
                $data['category_id'] = Category::firstOrCreate(['name' => $data['new_category']])->id;
            }

            unset($data['new_category']);
            $item->fill($data)->save();
        });

        return to_route('barang.index')->with('status', $isEdit ? 'Perubahan barang berhasil disimpan.' : 'Tambah barang berhasil.');
    }
}
