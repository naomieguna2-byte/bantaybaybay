@extends('layouts.admin-portal')

@section('title', 'User Management')

@section('admin')

<style>
    .um-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
    .um-top input{width:320px;max-width:60%;padding:12px 14px;border:1px solid #dbe6ec;border-radius:10px;font:inherit;font-size:14px}
    .um-add{padding:12px 22px;border:0;border-radius:10px;background:#0e8b99;color:#fff;font-weight:700;cursor:pointer;box-shadow:0 6px 14px rgba(14,139,153,.3)}
    .um-name{display:flex;align-items:center;gap:10px;font-weight:700}
    .um-av{width:32px;height:32px;border-radius:50%;background:#bfeef0;display:grid;place-items:center;font-size:13px;font-weight:700;color:#0b2f4d}
    .um-act{display:flex;gap:8px;justify-content:flex-end}
    .um-act form{margin:0}
    .um-act button{padding:7px 16px;border-radius:8px;border:1.5px solid #0e8b99;background:#fff;color:#0e8b99;font-weight:700;font-size:12px;cursor:pointer}
    .um-act button:hover{background:#f2fafb}
    .um-act .dis{border-color:#e5484d;color:#e5484d}
    .um-act .dis:hover{background:#fff1f1}
    .um-err{background:#fde0e0;color:#b3262b;padding:10px 14px;border-radius:10px;font-weight:600;margin-bottom:16px}

    dialog.um-dlg{border:0;border-radius:14px;padding:24px;width:420px;max-width:92vw;box-shadow:0 20px 60px rgba(11,47,77,.3)}
    dialog.um-dlg::backdrop{background:rgba(11,47,77,.45)}
    .um-dlg h3{margin:0 0 6px;font-size:20px;color:#0b2f4d}
    .um-dlg label{display:block;font-weight:700;font-size:13px;margin:12px 0 6px;color:#0b2f4d}
    .um-dlg input,.um-dlg select{width:100%;padding:11px 12px;border:1px solid #dbe6ec;border-radius:10px;font:inherit;font-size:14px;box-sizing:border-box}
    .um-dlg input:focus,.um-dlg select:focus{outline:0;border-color:#0e8b99}
    .um-dlg .row{display:flex;justify-content:space-between;gap:12px;padding:11px 0;border-bottom:1px solid #eef3f6;font-size:14px}
    .um-dlg .row span{color:#6b8196}
    .um-dlg .row b{color:#0b2f4d;text-align:right;word-break:break-all}
    .um-dlg .acts{display:flex;justify-content:flex-end;gap:10px;margin-top:20px}
    .um-save{padding:11px 24px;border:0;border-radius:10px;background:#0e8b99;color:#fff;font-weight:700;cursor:pointer}
</style>

@if(session('success'))
    <div class="ad-flash">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="um-err">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="um-err">{{ $errors->first() }}</div>
@endif

<div class="ad-card">

    <div class="um-top">
        <input type="text" id="q" placeholder="Search users...">
        <button type="button" class="um-add" id="addBtn">+ &nbsp;Add User</button>
    </div>

    <table class="ad-table" id="ut">
        <thead>
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            @foreach($users as $u)
                @php
                    $active = (bool) ($u->is_active ?? true);
                    $roleLabel = $u->role === 'admin' ? 'Administrator' : 'Resident';
                @endphp
                <tr>
                    <td><div class="um-name"><span class="um-av">{{ strtoupper(substr($u->name, 0, 1)) }}</span>{{ $u->name }}</div></td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $roleLabel }}</td>
                    <td>
                        @if($active)
                            <span class="ad-badge s-resolved">Active</span>
                        @else
                            <span class="ad-badge s-rejected">Disabled</span>
                        @endif
                    </td>
                    <td>
                        <div class="um-act">
                            <button type="button" class="btn-view"
                                data-name="{{ $u->name }}"
                                data-email="{{ $u->email }}"
                                data-role="{{ $roleLabel }}"
                                data-status="{{ $active ? 'Active' : 'Disabled' }}"
                                data-joined="{{ $u->created_at->format('M d, Y') }}"
                                data-reports="{{ $counts[$u->id] ?? 0 }}">View</button>

                            <button type="button" class="btn-edit"
                                data-id="{{ $u->id }}"
                                data-name="{{ $u->name }}"
                                data-email="{{ $u->email }}"
                                data-role="{{ $u->role }}">Edit</button>

                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}"
                                      onsubmit="return confirm('{{ $active ? 'Disable' : 'Enable' }} this user?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="{{ $active ? 'dis' : '' }}">{{ $active ? 'Disable' : 'Enable' }}</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>


<dialog class="um-dlg" id="addDlg">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <h3>Add User</h3>

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Role</label>
        <select name="role">
            <option value="user">Resident</option>
            <option value="admin">Administrator</option>
        </select>

        <label>Password</label>
        <input type="password" name="password" minlength="6" required>

        <div class="acts">
            <button type="button" class="ad-btn" onclick="this.closest('dialog').close()">Cancel</button>
            <button type="submit" class="um-save">Add User</button>
        </div>
    </form>
</dialog>


<dialog class="um-dlg" id="viewDlg">
    <h3>User Details</h3>
    <div class="row"><span>Name</span><b id="vName"></b></div>
    <div class="row"><span>Email</span><b id="vEmail"></b></div>
    <div class="row"><span>Role</span><b id="vRole"></b></div>
    <div class="row"><span>Status</span><b id="vStatus"></b></div>
    <div class="row"><span>Member since</span><b id="vJoined"></b></div>
    <div class="row"><span>Reports submitted</span><b id="vReports"></b></div>
    <div class="acts">
        <button type="button" class="ad-btn" onclick="this.closest('dialog').close()">Close</button>
    </div>
</dialog>


<dialog class="um-dlg" id="editDlg">
    <form method="POST" id="editForm" action="">
        @csrf
        @method('PATCH')
        <h3>Edit User</h3>

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Role</label>
        <select name="role">
            <option value="user">Resident</option>
            <option value="admin">Administrator</option>
        </select>

        <label>New password</label>
        <input type="password" name="password" minlength="6" placeholder="Leave blank to keep the current one">

        <div class="acts">
            <button type="button" class="ad-btn" onclick="this.closest('dialog').close()">Cancel</button>
            <button type="submit" class="um-save">Save Changes</button>
        </div>
    </form>
</dialog>

<script>
    const editUrl = "{{ route('admin.users.update', '__ID__') }}";
    const $ = id => document.getElementById(id);

    $('addBtn').addEventListener('click', () => $('addDlg').showModal());

    document.querySelectorAll('.btn-view').forEach(b => b.addEventListener('click', () => {
        const d = b.dataset;
        $('vName').textContent    = d.name;
        $('vEmail').textContent   = d.email;
        $('vRole').textContent    = d.role;
        $('vStatus').textContent  = d.status;
        $('vJoined').textContent  = d.joined;
        $('vReports').textContent = d.reports;
        $('viewDlg').showModal();
    }));

    document.querySelectorAll('.btn-edit').forEach(b => b.addEventListener('click', () => {
        const d = b.dataset, f = $('editForm');
        f.action = editUrl.replace('__ID__', d.id);
        f.elements['name'].value     = d.name;
        f.elements['email'].value    = d.email;
        f.elements['role'].value     = d.role;
        f.elements['password'].value = '';
        $('editDlg').showModal();
    }));

    $('q').addEventListener('input', e => {
        const v = e.target.value.toLowerCase();
        document.querySelectorAll('#ut tbody tr').forEach(r => {
            r.style.display = r.textContent.toLowerCase().includes(v) ? '' : 'none';
        });
    });
</script>

@endsection