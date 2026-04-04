@extends('layouts.app')

@section('title', 'Manajemen User')

@section('subtitle')
Total {{ $users->total() }} user terdaftar
@endsection

@section('header-actions')
<button onclick="document.getElementById('modalTambah').style.display='flex'" class="btn btn-primary">+ Tambah User</button>
@endsection

@section('content')

<div class="card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td style="color:var(--muted);">{{ $loop->iteration }}</td>
                <td style="font-weight:600;">{{ $user->name }}</td>
                <td style="color:var(--muted); font-size:13px;">{{ $user->email }}</td>
                <td>
                    @foreach($user->roles as $role)
                        @if($role->name === 'superadmin')
                            <span class="badge badge-accent">⭐ {{ $role->name }}</span>
                        @elseif($role->name === 'manager')
                            <span class="badge badge-warning">👔 {{ $role->name }}</span>
                        @else
                            <span class="badge badge-success">🧾 {{ $role->name }}</span>
                        @endif
                    @endforeach
                </td>
                <td style="font-size:12px; color:var(--muted);">{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <button onclick="openEdit({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}', '{{ $user->roles->first()?->name }}')" class="btn btn-ghost" style="padding:6px 12px; font-size:12px;">Edit</button>
                        @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="padding:6px 12px; font-size:12px; background:rgba(239,68,68,0.1); color:var(--danger); border:1px solid rgba(239,68,68,0.3);">Hapus</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:var(--muted); padding:48px;">
                    <div style="font-size:32px; margin-bottom:8px;">👥</div>
                    Belum ada user.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($users->hasPages())
    <div style="margin-top:16px; display:flex; justify-content:flex-end;">
        {{ $users->links() }}
    </div>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="modalTambah" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:999; align-items:center; justify-content:center;">
    <div class="card" style="width:480px; border-radius:20px;">
        <div class="font-display" style="font-size:16px; font-weight:700; margin-bottom:20px;">➕ Tambah User</div>
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Nama *</label>
                <input type="text" name="name" required>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Email *</label>
                <input type="email" name="email" required>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Password *</label>
                <input type="password" name="password" required minlength="6">
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Role *</label>
                <select name="role" required>
                    <option value="kasir">🧾 Kasir</option>
                    <option value="manager">👔 Manager</option>
                    <option value="superadmin">⭐ Super Admin</option>
                </select>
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
        <div class="font-display" style="font-size:16px; font-weight:700; margin-bottom:20px;">✏️ Edit User</div>
        <form method="POST" id="formEdit">
            @csrf
            @method('PUT')
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Nama *</label>
                <input type="text" name="name" id="editName" required>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Email *</label>
                <input type="email" name="email" id="editEmail" required>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Password Baru <span style="color:var(--muted); font-size:11px;">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" minlength="6">
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Role *</label>
                <select name="role" id="editRole" required>
                    <option value="kasir">🧾 Kasir</option>
                    <option value="manager">👔 Manager</option>
                    <option value="superadmin">⭐ Super Admin</option>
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
function openEdit(id, name, email, role) {
    document.getElementById('editName').value = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editRole').value = role;
    document.getElementById('formEdit').action = '/users/' + id;
    document.getElementById('modalEdit').style.display = 'flex';
}
</script>

@endsection