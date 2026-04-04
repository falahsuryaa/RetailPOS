@extends('layouts.app')

@section('title', 'Manajemen Supplier')

@section('subtitle')
Total {{ $suppliers->total() }} supplier terdaftar
@endsection

@section('header-actions')
<button onclick="document.getElementById('modalTambah').style.display='flex'" class="btn btn-primary">+ Tambah Supplier</button>
@endsection

@section('content')

<div class="card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Supplier</th>
                <th>Contact Person</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
            <tr>
                <td style="color:var(--muted);">{{ $loop->iteration }}</td>
                <td style="font-weight:600;">{{ $supplier->name }}</td>
                <td style="color:var(--muted);">{{ $supplier->contact_person ?? '-' }}</td>
                <td>{{ $supplier->phone ?? '-' }}</td>
                <td>{{ $supplier->email ?? '-' }}</td>
                <td>
                    @if($supplier->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <button onclick="openEdit({{ $supplier->id }}, '{{ $supplier->name }}', '{{ $supplier->phone }}', '{{ $supplier->email }}', '{{ $supplier->address }}', '{{ $supplier->contact_person }}')" class="btn btn-ghost" style="padding:6px 12px; font-size:12px;">Edit</button>
                        <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Hapus supplier ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="padding:6px 12px; font-size:12px; background:rgba(239,68,68,0.1); color:var(--danger); border:1px solid rgba(239,68,68,0.3);">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; color:var(--muted); padding:48px;">
                    <div style="font-size:32px; margin-bottom:8px;">🚚</div>
                    Belum ada supplier.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($suppliers->hasPages())
    <div style="margin-top:16px; display:flex; justify-content:flex-end;">
        {{ $suppliers->links() }}
    </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="modalTambah" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:999; align-items:center; justify-content:center;">
    <div class="card" style="width:520px; border-radius:20px;">
        <div class="font-display" style="font-size:16px; font-weight:700; margin-bottom:20px;">➕ Tambah Supplier</div>
        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px;">
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Nama Supplier *</label>
                    <input type="text" name="name" required>
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Contact Person</label>
                    <input type="text" name="contact_person">
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Phone</label>
                    <input type="text" name="phone">
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Email</label>
                    <input type="email" name="email">
                </div>
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Alamat</label>
                <textarea name="address" rows="2" style="resize:vertical;"></textarea>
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
    <div class="card" style="width:520px; border-radius:20px;">
        <div class="font-display" style="font-size:16px; font-weight:700; margin-bottom:20px;">✏️ Edit Supplier</div>
        <form method="POST" id="formEdit">
            @csrf
            @method('PUT')
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px;">
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Nama Supplier *</label>
                    <input type="text" name="name" id="editName" required>
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Contact Person</label>
                    <input type="text" name="contact_person" id="editContact">
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Phone</label>
                    <input type="text" name="phone" id="editPhone">
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Email</label>
                    <input type="email" name="email" id="editEmail">
                </div>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Alamat</label>
                <textarea name="address" id="editAddress" rows="2" style="resize:vertical;"></textarea>
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Status</label>
                <select name="is_active" id="editStatus">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalEdit').style.display='none'" class="btn btn-ghost">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEdit(id, name, phone, email, address, contact) {
    document.getElementById('editName').value = name;
    document.getElementById('editPhone').value = phone;
    document.getElementById('editEmail').value = email;
    document.getElementById('editAddress').value = address;
    document.getElementById('editContact').value = contact;
    document.getElementById('formEdit').action = '/suppliers/' + id;
    document.getElementById('modalEdit').style.display = 'flex';
}
</script>

@endsection