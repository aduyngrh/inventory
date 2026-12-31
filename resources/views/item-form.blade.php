@php
    $prefix = $item->exists ? 'edit-'.$item->id.'-' : 'add-';
    $useOld = $item->exists ? (string) old('_edit_item') === (string) $item->id : ! old('_edit_item');
    $fieldValue = fn ($field, $default = null) => $useOld ? old($field, $default) : $default;
@endphp
        @if ($useOld && $errors->any())
            <ul class="errors" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form class="item-form" method="POST" action="{{ $item->exists ? route('barang.update', $item) : route('barang.store') }}">
            @csrf
            @if ($item->exists)
                @method('PUT')
                <input type="hidden" name="_edit_item" value="{{ $item->id }}">
            @endif
            @foreach (['sku' => ['Kode barang (SKU)', 50], 'name' => ['Nama barang', 150], 'unit' => ['Satuan (misalnya pcs atau dus)', 30]] as $field => [$label, $length])
                <div class="field">
                    <label for="{{ $prefix }}{{ $field }}">{{ $label }}</label>
                    <input id="{{ $prefix }}{{ $field }}" name="{{ $field }}" maxlength="{{ $length }}" value="{{ $fieldValue($field, $item->$field) }}" required>
                </div>
            @endforeach
            <div class="field">
                <label for="{{ $prefix }}category_id">Kategori</label>
                <select id="{{ $prefix }}category_id" name="category_id">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $fieldValue('category_id', $item->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="{{ $prefix }}new_category">Atau buat kategori baru <small>(kosongkan jika ingin memilih kategori di atas)</small></label>
                <input id="{{ $prefix }}new_category" name="new_category" maxlength="100" value="{{ $fieldValue('new_category') }}" aria-describedby="{{ $prefix }}category-help">
                <small id="{{ $prefix }}category-help">Kosongkan jika kategori sudah dipilih di atas. Nama baru akan dibuat otomatis.</small>
            </div>
            <div class="field">
                <label for="{{ $prefix }}minimum_stock">Stok minimum</label>
                <input id="{{ $prefix }}minimum_stock" name="minimum_stock" type="number" min="0" max="2147483647" step="1" value="{{ $fieldValue('minimum_stock', $item->minimum_stock ?? 0) }}" required>
            </div>
            <div class="item-form-actions">@if (! $item->exists || ($inModal ?? false))<button type="button" class="item-cancel" data-close-item>Batal</button>@endif<button type="submit">Simpan Barang</button></div>
        </form>
