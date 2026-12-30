@extends('layouts.app')

@section('content')
@push('styles')
<style>
    .users-hero { min-height:132px; display:flex; align-items:center; justify-content:space-between; gap:20px; padding:24px 28px; margin-bottom:24px; border-radius:18px; color:#fff; background:linear-gradient(125deg,#202939 0%,#30394a 62%,#243e5a 100%); }
    .users-hero-content { display:flex; flex-direction:column; align-items:flex-start; justify-content:center; min-width:0; }
    .users-hero h2 { font-size:2rem; letter-spacing:-.04em; margin:0 0 6px; line-height:1.15; }
    .users-hero p { margin:0; color:#CDD3DD; }
    .admin-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 10px; margin-bottom:12px; border-radius:999px; border:1px solid rgba(255,255,255,.12); background:rgba(255,255,255,.09); font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.08em; line-height:1; }
    .admin-badge::before { content:''; width:7px; height:7px; border-radius:50%; background:#66A3FF; box-shadow:0 0 0 4px rgba(102,163,255,.12); }
    .users-card { border-radius:16px; overflow:hidden; }
    .users-card-header { min-height:76px; display:flex; align-items:center; justify-content:space-between; gap:16px; padding:16px 20px; border-bottom:1px solid #EEF0F4; }
    .users-card-header h5 { margin:0; font-size:1rem; font-weight:800; }
    .user-avatar { width:38px; height:38px; display:grid; place-items:center; flex:0 0 38px; border-radius:11px; background:#EDF4FF; color:#3977C7; font-size:.78rem; font-weight:800; }
    .user-cell { display:flex; align-items:center; gap:10px; }
    .status-select { min-width:118px; }
    .key-preview { max-width:220px; border:1px solid #EEF0F4; border-radius:10px; background:#FAFBFC; }
    .api-url { max-width:240px; word-break:break-word; }
    .create-user-modal .modal-content { border-radius:18px; }
    .create-user-modal .modal-header, .create-user-modal .modal-footer { border-color:#EEF0F4; }
    .password-wrap { position:relative; }
    .password-wrap .form-control { padding-right:48px; }
    .modal-password-toggle { position:absolute; right:7px; top:50%; transform:translateY(-50%); width:36px; height:36px; border:0; background:transparent; color:#667085; border-radius:8px; }
    .edit-user-modal .modal-content { border-radius:18px; }
    .edit-user-modal .modal-header, .edit-user-modal .modal-footer { border-color:#EEF0F4; }
    @media (max-width:767.98px) { .users-hero { align-items:flex-start; flex-direction:column; padding:20px; } .users-card-header { align-items:flex-start; flex-direction:column; } }
</style>
@endpush

<div class="container-fluid px-0">
    <section class="users-hero" aria-label="Manage users header">
        <div class="users-hero-content">
            <div class="admin-badge">Administration</div>
            <h2>Manage Users</h2>
            <p>Control account access, API connections, and user status.</p>
        </div>
        <button type="button" class="btn text-white px-4" style="background:#E37216;" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus me-1"></i> Add User
        </button>
    </section>

    <div class="card users-card">
        <div class="card-header users-card-header">
            <div>
                <h5>Users</h5>
                <p class="text-muted mb-0 small">Accounts and Bybit API configuration</p>
            </div>
            <span class="badge bg-dark">{{ $users->count() }} Users</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>API Keys</th>
                            <th>API URL</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        @php
                            $initials = strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1));
                        @endphp
                        <tr id="user-{{ $user->id }}">
                            <td>
                                <div class="user-cell">
                                    <span class="user-avatar">{{ $initials ?: 'U' }}</span>
                                    <div><strong>{{ $user->first_name }} {{ $user->last_name }}</strong></div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <select class="form-select form-select-sm status-select" data-current="{{ $user->status }}" onchange="updateStatus({{ $user->id }}, this)">
                                    <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $user->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="suspended" {{ $user->status == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleKeys({{ $user->id }})">
                                    <i class="bi bi-eye me-1"></i> View Keys
                                </button>
                                <div id="keys-{{ $user->id }}" class="key-preview mt-2 p-2 d-none">
                                    <small class="text-muted d-block"><strong>Key:</strong> {{ Str::limit($user->bybit_api_key, 24) }}</small>
                                    <small class="text-muted d-block"><strong>Secret:</strong> {{ Str::limit($user->bybit_api_secret, 24) }}</small>
                                </div>
                            </td>
                            <td><div class="api-url small text-muted">{{ $user->api_url ?: 'Not configured' }}</div></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="openEditUser({{ $user->id }})">
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteUser({{ $user->id }})">
                                        <i class="bi bi-trash me-1"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">No users found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade create-user-modal" id="createUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header px-4 py-3">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Administration</span>
                    <h5 class="modal-title fw-bold mb-0">Create User</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-sm-6"><label class="form-label" for="first_name">First Name</label><input type="text" id="first_name" class="form-control" placeholder="First name"></div>
                    <div class="col-sm-6"><label class="form-label" for="last_name">Last Name</label><input type="text" id="last_name" class="form-control" placeholder="Last name"></div>
                    <div class="col-sm-6"><label class="form-label" for="email">Email</label><input type="email" id="email" class="form-control" placeholder="name@example.com"></div>
                    <div class="col-sm-6">
                        <label class="form-label" for="password">Password</label>
                        <div class="password-wrap">
                            <input type="password" id="password" class="form-control" placeholder="Minimum 6 characters">
                            <button type="button" class="modal-password-toggle" data-target="password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-sm-6"><label class="form-label" for="bybit_api_key">Bybit API Key</label><input type="text" id="bybit_api_key" class="form-control" placeholder="API key"></div>
                    <div class="col-sm-6">
                        <label class="form-label" for="bybit_api_secret">Bybit API Secret</label>
                        <div class="password-wrap">
                            <input type="password" id="bybit_api_secret" class="form-control" placeholder="API secret">
                            <button type="button" class="modal-password-toggle" data-target="bybit_api_secret" aria-label="Show secret"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-sm-8"><label class="form-label" for="api_url">API URL</label><input type="text" id="api_url" class="form-control" placeholder="https://example.com/api"></div>
                    <div class="col-sm-4">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer px-4 py-3">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="createUserBtn" class="btn text-white" style="background:#E37216;" onclick="createUser()">
                    <i class="bi bi-person-plus me-1"></i> Create User
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade edit-user-modal" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header px-4 py-3">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">User Administration</span>
                    <h5 class="modal-title fw-bold mb-0">Edit User</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="edit_user_id">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="edit_first_name">First Name</label>
                        <input type="text" id="edit_first_name" class="form-control" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="edit_last_name">Last Name</label>
                        <input type="text" id="edit_last_name" class="form-control" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="edit_email">Email</label>
                        <input type="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="edit_password">New Password</label>
                        <div class="password-wrap">
                            <input type="password" id="edit_password" class="form-control" placeholder="Leave blank to keep current password">
                            <button type="button" class="modal-password-toggle" data-target="edit_password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="edit_bybit_api_key">Bybit API Key</label>
                        <input type="text" id="edit_bybit_api_key" class="form-control">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="edit_bybit_api_secret">Bybit API Secret</label>
                        <div class="password-wrap">
                            <input type="password" id="edit_bybit_api_secret" class="form-control">
                            <button type="button" class="modal-password-toggle" data-target="edit_bybit_api_secret" aria-label="Show API secret"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="edit_api_url">API URL</label>
                        <input type="text" id="edit_api_url" class="form-control" placeholder="https://example.com/api">
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label" for="edit_status">Status</label>
                        <select id="edit_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label" for="edit_role">Role</label>
                        <select id="edit_role" class="form-select">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer px-4 py-3">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="updateUserBtn" class="btn text-white px-4" style="background:#3977C7;" onclick="updateUser()">
                    <i class="bi bi-check2-circle me-1"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
@php
$editUsers = $users->map(function ($user) {
    return [
        'id' => $user->id,
        'first_name' => $user->first_name,
        'last_name' => $user->last_name,
        'email' => $user->email,
        'bybit_api_key' => $user->bybit_api_key,
        'bybit_api_secret' => $user->bybit_api_secret,
        'api_url' => $user->api_url,
        'status' => $user->status,
        'role' => $user->role,
    ];
})->keyBy('id')->toArray();
@endphp
<script>
    const userCsrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
    const editUsers = @json($editUsers);

    document.querySelectorAll('.modal-password-toggle').forEach(button => {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            if (!input) return;
            const icon = this.querySelector('i');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            if (icon) icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    async function createUser() {
        const btn = document.getElementById('createUserBtn');
        const payload = {
            first_name: document.getElementById('first_name').value.trim(),
            last_name: document.getElementById('last_name').value.trim(),
            email: document.getElementById('email').value.trim(),
            password: document.getElementById('password').value,
            status: document.getElementById('status').value,
            bybit_api_key: document.getElementById('bybit_api_key').value.trim(),
            bybit_api_secret: document.getElementById('bybit_api_secret').value.trim(),
            api_url: document.getElementById('api_url').value.trim(),
        };

        if (btn) btn.disabled = true;
        try {
            const response = await fetch('/dashboard/users', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': userCsrfToken
                },
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') {
                throw new Error(result.message || 'Failed to create user');
            }
            const modalEl = document.getElementById('createUserModal');
            const modalInstance = window.bootstrap?.Modal?.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();
            alert('User created successfully!');
            location.reload();
        } catch (error) {
            alert(error.message);
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    function openEditUser(id) {
        const user = editUsers[String(id)];
        if (!user) {
            alert('User data could not be loaded.');
            return;
        }

        document.getElementById('edit_user_id').value = user.id;
        document.getElementById('edit_first_name').value = user.first_name || '';
        document.getElementById('edit_last_name').value = user.last_name || '';
        document.getElementById('edit_email').value = user.email || '';
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_bybit_api_key').value = user.bybit_api_key || '';
        document.getElementById('edit_bybit_api_secret').value = user.bybit_api_secret || '';
        document.getElementById('edit_api_url').value = user.api_url || '';
        document.getElementById('edit_status').value = user.status || 'active';
        document.getElementById('edit_role').value = user.role || 'user';

        const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
        modal.show();
    }

    async function updateUser() {
        const id = document.getElementById('edit_user_id').value;
        const btn = document.getElementById('updateUserBtn');
        const password = document.getElementById('edit_password').value;

        const payload = {
            first_name: document.getElementById('edit_first_name').value.trim(),
            last_name: document.getElementById('edit_last_name').value.trim(),
            email: document.getElementById('edit_email').value.trim(),
            bybit_api_key: document.getElementById('edit_bybit_api_key').value.trim(),
            bybit_api_secret: document.getElementById('edit_bybit_api_secret').value.trim(),
            api_url: document.getElementById('edit_api_url').value.trim(),
            status: document.getElementById('edit_status').value,
            role: document.getElementById('edit_role').value,
        };

        if (password) payload.password = password;

        if (btn) btn.disabled = true;
        try {
            const response = await fetch(`/dashboard/users/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': userCsrfToken
                },
                body: JSON.stringify(payload)
            });
            const result = await response.json().catch(() => ({}));
            if (!response.ok || result.status !== 'success') {
                throw new Error(result.message || Object.values(result.errors || {}).flat().join(' ') || 'Failed to update user');
            }

            const modalInstance = bootstrap.Modal.getInstance(document.getElementById('editUserModal'));
            if (modalInstance) modalInstance.hide();
            alert('User information updated successfully!');
            location.reload();
        } catch (error) {
            alert(error.message);
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    async function updateStatus(id, selectEl) {
        const previous = selectEl.dataset.current;
        const status = selectEl.value;
        selectEl.disabled = true;
        try {
            const response = await fetch(`/dashboard/users/${id}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': userCsrfToken
                },
                body: JSON.stringify({ status })
            });
            const result = await response.json().catch(() => ({}));
            if (!response.ok || (result.status && result.status !== 'success')) {
                throw new Error(result.message || 'Failed to update status');
            }
            selectEl.dataset.current = status;
        } catch (error) {
            selectEl.value = previous;
            alert(error.message);
        } finally {
            selectEl.disabled = false;
        }
    }

    function toggleKeys(id) {
        document.getElementById(`keys-${id}`)?.classList.toggle('d-none');
    }

    async function deleteUser(id) {
        if (!confirm('Delete this user?')) return;
        try {
            const response = await fetch(`/dashboard/users/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': userCsrfToken
                }
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') {
                throw new Error(result.message || 'Failed to delete user');
            }
            document.getElementById(`user-${id}`)?.remove();
        } catch (error) {
            alert(error.message);
        }
    }
</script>
@endpush
@endsection