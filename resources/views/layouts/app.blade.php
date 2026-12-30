<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Dashboard') }}</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    <!-- jQuery (required) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <link rel="shortcut icon" href="/logo.png" type="image/x-icon">

    <style>
        :root { --brand-primary:#E37216; --brand-soft:#FFF4E8; --bg-color:#F3F5F9; --sidebar-width:264px; --ink:#172033; }
        body { background:linear-gradient(180deg,#F7F8FB 0%,#F1F3F7 100%); font-family:'Inter',sans-serif; color:var(--ink); }
        .wrapper { display:flex; min-height:100vh; }
        .sidebar { width:var(--sidebar-width); background:rgba(255,255,255,.96); border-right:1px solid #E7EAF0; padding:1.35rem 1rem; flex-shrink:0; box-shadow:6px 0 24px rgba(27,39,58,.025); }
        .brand-logo { color:#111827; font-weight:800; font-size:1.25rem; display:flex; align-items:center; gap:10px; margin:0 .45rem 1.5rem; letter-spacing:-.03em; }
        .brand-logo img { width:36px; height:36px; object-fit:contain; }
        .content { flex-grow:1; padding:1.75rem; width:100%; min-width:0; }
        .nav-link { color:#667085; font-weight:600; padding:.72rem .82rem; border-radius:10px; margin-bottom:.25rem; transition:.16s ease; display:flex; align-items:center; }
        .nav-link i { width:21px; font-size:1.05rem; }
        .nav-link:hover { background:#F7F8FA; color:#344054; transform:translateX(2px); }
        .nav-link.active { background:var(--brand-soft); color:#C95D10; box-shadow:inset 3px 0 0 var(--brand-primary); }
        .navbar { border:1px solid #ECEFF3; }
        .card { border:1px solid rgba(220,224,231,.72) !important; box-shadow:0 8px 28px rgba(38,48,65,.055) !important; }
        .rounded-4 { border-radius:16px !important; }
        .btn { border-radius:10px; font-weight:600; transition:.16s ease; }
        .btn:hover { transform:translateY(-1px); }
        .btn-primary, .btn-warning { background:var(--brand-primary); border-color:var(--brand-primary); color:#fff; }
        .form-control, .form-select { border-radius:10px; border-color:#D8DEE8; min-height:42px; }
        .form-control:focus, .form-select:focus { border-color:var(--brand-primary); box-shadow:0 0 0 4px rgba(227,114,22,.10); }
        .modal-content { border-radius:18px; }
        .mobile-header { background:rgba(255,255,255,.96); padding:.9rem 1rem; border-bottom:1px solid #e0e0e0; display:flex; align-items:center; justify-content:space-between; }
        .mobile-header .brand-logo { margin:0; }
        @media (max-width:767.98px) { .content { padding:1rem; } }
    </style>
</head>
<body>

    <div class="mobile-header d-md-none">
        <div class="brand-logo mb-0">
            <img src="/logo.png" alt="Logo"> {{ config('app.name') }}
        </div>
        <button class="btn btn-outline-dark" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <div class="wrapper">
        <aside class="sidebar d-none d-md-flex flex-column">
            <div class="brand-logo">
                <img src="/logo.png" alt="Logo"> {{ config('app.name') }}
            </div>
            @include('layouts.partials.nav-links')
        </aside>

        <main class="content">
            <!-- TOP NAVBAR -->
            <nav class="navbar navbar-expand-lg mb-4 bg-white rounded-3 shadow-sm px-3 py-2">
                
                <div class="container-fluid">

                    <div>
                        <h6 class="mb-0 fw-bold">Dashboard</h6>
                    </div>

                    <div class="d-flex align-items-center gap-3 ms-auto">

                        <!-- Notifications -->
                        <button class="btn btn-light position-relative">
                            <i class="bi bi-bell"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge bg-dark">
                                0
                            </span>
                        </button>

                        <!-- USER DROPDOWN -->
                        <div class="dropdown">

                            <a class="d-flex align-items-center text-decoration-none dropdown-toggle"
                            href="#"
                            data-bs-toggle="dropdown">

                                <div class="bg-dark text-white rounded-circle d-flex justify-content-center align-items-center"
                                    style="width:35px;height:35px;">
                                    <i class="bi bi-person"></i>
                                </div>

                                <span class="ms-2 fw-medium text-dark">
                                    {{ Auth::user()->first_name ?? 'User' }}
                                </span>

                            </a>

                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                <li>
                                    <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                        <i class="bi bi-key me-2"></i> Change Password
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <form method="POST" action="/logout">
                                        @csrf
                                        <button class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>

                            </ul>

                            <div class="modal fade" id="changePasswordModal" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content rounded-4 border-0 shadow">

                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Change Password</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <form id="changePasswordForm">
                                            <div class="modal-body">

                                                <div class="mb-3">
                                                    <label class="form-label">Current Password</label>
                                                    <div class="position-relative">
                                                        <input type="password" id="current_password" class="form-control pe-5" required>
                                                        <button type="button" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-1 border-0 password-toggle-layout" data-layout-password="current_password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">New Password</label>
                                                    <div class="position-relative">
                                                        <input type="password" id="new_password" class="form-control pe-5" minlength="6" required>
                                                        <button type="button" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-1 border-0 password-toggle-layout" data-layout-password="new_password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Confirm Password</label>
                                                    <div class="position-relative">
                                                        <input type="password" id="confirm_password" class="form-control pe-5" minlength="6" required>
                                                        <button type="button" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-1 border-0 password-toggle-layout" data-layout-password="confirm_password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" class="btn text-white" style="background:#E37216;">
                                                    Update Password
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </nav>

            @yield('content')

        </main>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas">
        <div class="offcanvas-header">
            <div class="brand-logo"><img src="/logo.png" alt="Logo"> Bittigerverse</div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            @include('layouts.partials.nav-links')
        </div>
    </div>

    <script>
        document.querySelectorAll('.password-toggle-layout').forEach(button => {
            button.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.layoutPassword);
                const icon = this.querySelector('i');
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
                this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });

        document.getElementById('changePasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const current_password = document.getElementById('current_password').value;
            const new_password = document.getElementById('new_password').value;
            const confirm_password = document.getElementById('confirm_password').value;

            if (new_password !== confirm_password) {
                alert("Passwords do not match");
                return;
            }

            try {
                const res = await fetch('/dashboard/change-password', {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        current_password,
                        new_password,
                        new_password_confirmation: confirm_password
                    })
                });

                const data = await res.json();

                if (data.status === 'success') {
                    alert("Password updated successfully");

                    // close modal
                    bootstrap.Modal.getInstance(document.getElementById('changePasswordModal')).hide();

                    // reset form
                    document.getElementById('changePasswordForm').reset();

                } else {
                    alert(data.message || "Failed to update password");
                }

            } catch (err) {
                console.error(err);
                alert("Something went wrong");
            }
        });
        </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>