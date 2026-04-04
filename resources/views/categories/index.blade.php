@extends('layouts.app')

@section('title', 'Manajemen Kategori')

@section('subtitle')
Total {{ $categories->count() }} kategori terdaftar
@endsection

@section('header-actions')
<button onclick="document.getElementById('modalTambah').style.display='flex'" class="btn btn-primary">+ Tambah Kategori</button>
@endsection

@section('content')

{{-- Table --}}
<div class="card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Kategori</th>
                <th>Slug</th>
                <th>Deskripsi</th>
                <th>Jumlah Produk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td style="color:var(--muted);">{{ $loop->iteration }}</td>
                <td style="font-weight:600;">{{ $category->name }}</td>
                <td><span class="badge badge-accent">{{ $category->slug }}</span></td>
                <td style="color:var(--muted); font-size:13px;">{{ $category->description ?? '-' }}</td>
                <td><span class="badge badge-success">{{ $category->products_count }} produk</span></td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <button onclick="openEdit({{ $category->id }}, '{{ $category->name }}', '{{ $category->description }}')" class="btn btn-ghost" style="padding:6px 12px; font-size:12px;">Edit</button>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="padding:6px 12px; font-size:12px; background:rgba(239,68,68,0.1); color:var(--danger); border:1px solid rgba(239,68,68,0.3);">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:var(--muted); padding:48px;">
                    <div style="font-size:32px; margin-bottom:8px;">🗂️</div>
                    Belum ada kategori.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal Tambah --}}
<div id="modalTambah" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:999; align-items:center; justify-content:center;">
    <div class="card" style="width:480px; border-radius:20px;">
        <div class="font-display" style="font-size:16px; font-weight:700; margin-bottom:20px;">➕ Tambah Kategori</div>
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Nama Kategori *</label>
                <input type="text" name="name" required placeholder="Contoh: Makanan & Minuman">
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Deskripsi</label>
                <textarea name="description" rows="3" style="resize:vertical;" placeholder="Deskripsi kategori (opsional)"></textarea>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalTambah').style.display='none'" class="btn btn-ghost">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modalEdit" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:999; align-items:center; justify-content:center;">
    <div class="card" style="width:480px; border-radius:20px;">
        <div class="font-display" style="font-size:16px; font-weight:700; margin-bottom:20px;">✏️ Edit Kategori</div>
        <form method="POST" id="formEdit">
            @csrf
            @method('PUT')
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Nama Kategori *</label>
                <input type="text" name="name" id="editName" required>
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Deskripsi</label>
                <textarea name="description" id="editDesc" rows="3" style="resize:vertical;"></textarea>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalEdit').style.display='none'" class="btn btn-ghost">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEdit(id, name, desc) {
    document.getElementById('editName').value = name;
    document.getElementById('editDesc').value = desc;
    document.getElementById('formEdit').action = '/categories/' + id;
    document.getElementById('modalEdit').style.display = 'flex';
}
</script>

@endsection