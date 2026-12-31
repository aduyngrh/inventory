@extends('admin-layout')

@section('title', 'Data Barang')

@push('styles')
    <link rel="stylesheet" href="{{ asset('materio/inventory.css') }}">
@endpush

@section('content')
<section class="card inventory">
    @isset($item)
        <h1>{{ $item->exists ? 'Edit Barang' : 'Tambah Barang' }}</h1>
        @include('item-form')
    @else
        <header class="toolbar inventory-heading">
            <div><span class="inventory-eyebrow">Inventaris</span><h1>Data Barang</h1><p>Kelola daftar barang, kategori, dan batas stok minimum.</p></div>
            <button type="button" id="open-add-item" data-open-item="add-item-dialog" aria-controls="add-item-dialog" aria-haspopup="dialog"><span aria-hidden="true">＋</span> Tambah Barang</button>
        </header>
        <dialog id="add-item-dialog" class="item-dialog" aria-labelledby="add-item-title" @if ((! old('_edit_item') && ($errors->any() || session()->hasOldInput('sku'))) || request()->boolean('tambah')) data-reopen @endif>
            <header class="item-dialog-header">
                <div><span class="inventory-eyebrow">Inventaris · Barang baru</span><h2 id="add-item-title">Tambah Barang</h2><p>Isi detail barang untuk menambahkannya ke inventaris.</p></div>
                <button type="button" class="item-cancel" data-close-item aria-label="Tutup modal">×</button>
            </header>
            @include('item-form', ['item' => new \App\Models\Item])
        </dialog>
        <script src="{{ asset('materio/inventory.js') }}" defer></script>
        @if (session('status'))
            <div class="inventory-toast">
                <span aria-hidden="true">✓</span>
                <span role="status">{{ session('status') }}</span>
                <button type="button" data-close-toast aria-label="Tutup notifikasi">×</button>
            </div>
        @endif
        <form class="search" id="item-search" role="search" aria-label="Pencarian barang" action="{{ route('barang.index') }}" method="GET">
            <label for="q">Cari barang</label>
            <p>Temukan barang berdasarkan nama atau kode SKU.</p>
            <div class="search-controls">
                <div class="search-field">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg>
                    <input id="q" type="search" name="q" maxlength="150" value="{{ $search }}" placeholder="Masukkan nama atau kode SKU">
                </div>
                <button type="submit">Cari</button>
                @if ($search !== '')
                    <a class="inventory-outline" href="{{ route('barang.index') }}">Reset</a>
                @endif
            </div>
            <p class="search-status" id="search-status" role="status" aria-live="polite"></p>
        </form>
        <div id="inventory-results">
        <div class="inventory-list-heading"><h2>Daftar Barang</h2><span>{{ $items->count() }} barang di halaman ini</span></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">SKU</th><th scope="col">Nama</th><th scope="col">Kategori</th><th scope="col">Satuan</th><th scope="col">Stok</th><th scope="col">Minimum</th><th scope="col">Aksi</th></tr></thead>
                @forelse ($items->getCollection()->groupBy('category_id') as $categoryItems)
                    <tbody>
                        @foreach ($categoryItems as $row)
                        <tr>
                            <td><code class="inventory-tag sku-tag">{{ $row->sku }}</code></td>
                            <td class="inventory-item-name">{{ $row->name }}</td>
                            <td><span class="inventory-tag category-tag">{{ $row->category->name }}</span></td>
                            <td>{{ $row->unit }}</td>
                            <td>
                                <span @class(['inventory-tag', 'stock-tag', 'stock-low' => $row->stock < $row->minimum_stock])>
                                    {{ $row->stock }}
                                    @if ($row->stock < $row->minimum_stock)
                                        <small>Di bawah minimum</small>
                                    @endif
                                </span>
                            </td>
                            <td>{{ $row->minimum_stock }}</td>
                            <td>
                                <button type="button" class="inventory-outline inventory-icon" data-open-item="edit-item-{{ $row->id }}" aria-controls="edit-item-{{ $row->id }}" aria-haspopup="dialog" aria-label="Edit {{ $row->name }}" title="Edit {{ $row->name }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 6 4 4M4 20l4.5-1 11-11a2.8 2.8 0 0 0-4-4l-11 11z"/></svg>
                                </button>
                                <button type="button" class="inventory-outline inventory-icon inventory-delete" data-open-item="delete-item-{{ $row->id }}" aria-controls="delete-item-{{ $row->id }}" aria-haspopup="dialog" aria-label="Hapus {{ $row->name }}" title="Hapus {{ $row->name }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16 M9 7V4h6v3 M6 7l1 13h10l1-13 M10 11v6 M14 11v6"/></svg>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                @empty
                    <tbody>
                        <tr><td colspan="7" class="inventory-empty">
                            <strong>{{ $search === '' ? 'Belum ada barang.' : 'Tidak ada barang yang cocok.' }}</strong>
                            <span>{{ $search === '' ? 'Klik Tambah Barang untuk mengisi daftar.' : 'Coba nama atau SKU lain, atau reset pencarian.' }}</span>
                        </td></tr>
                    </tbody>
                @endforelse
            </table>
        </div>
        @foreach ($items as $row)
            <dialog id="edit-item-{{ $row->id }}" class="item-dialog" aria-labelledby="edit-item-title-{{ $row->id }}" @if ((string) old('_edit_item') === (string) $row->id) data-reopen @endif>
                <header class="item-dialog-header">
                    <div><h2 id="edit-item-title-{{ $row->id }}">Edit Barang</h2><p>{{ $row->name }}</p></div>
                    <button type="button" class="item-cancel" data-close-item aria-label="Tutup modal">×</button>
                </header>
                @include('item-form', ['item' => $row, 'inModal' => true])
            </dialog>
            <dialog id="delete-item-{{ $row->id }}" class="item-dialog item-dialog-delete" aria-labelledby="delete-item-title-{{ $row->id }}">
                <div class="delete-dialog-body">
                    <span class="delete-dialog-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M4 7h16 M9 7V4h6v3 M6 7l1 13h10l1-13 M10 11v6 M14 11v6"/></svg>
                    </span>
                    <h2 id="delete-item-title-{{ $row->id }}">Hapus Barang?</h2>
                    <p class="delete-dialog-name">{{ $row->name }}</p>
                    <p class="delete-dialog-sku">SKU: {{ $row->sku }}</p>
                    <p class="delete-dialog-warning">Barang ini akan dihapus permanen dari daftar inventaris dan tidak dapat dikembalikan.</p>
                    <form method="POST" action="{{ route('barang.destroy', $row) }}" class="item-delete-form">
                        @csrf
                        @method('DELETE')
                        <div class="item-form-actions">
                            <button type="button" class="item-cancel" data-close-item>Batal</button>
                            <button type="submit" class="item-delete-confirm">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16 M9 7V4h6v3 M6 7l1 13h10l1-13 M10 11v6 M14 11v6"/></svg>
                                Ya, Hapus
                            </button>
                        </div>
                    </form>
                    <button type="button" class="item-cancel delete-dialog-close" data-close-item aria-label="Tutup modal">×</button>
                </div>
            </dialog>
        @endforeach
        <nav class="pagination" aria-label="Navigasi halaman barang">
            <span class="page-info">{{ $items->count() }} dari {{ $items->total() }} barang</span>
            <div class="page-numbers">
                @foreach ($items->getUrlRange(max(1, $items->currentPage() - 2), min($items->lastPage(), $items->currentPage() + 2)) as $page => $url)
                    @if ($page == $items->currentPage())
                        <span class="page-number page-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="page-number" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            </div>
        </nav>
        </div>
    @endisset
</section>
@endsection
