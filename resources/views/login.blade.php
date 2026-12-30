<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | Bittigerverse</title>
    
    <link rel="shortcut icon" href="/logo.png" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root { --brand-primary:#E37216; --brand-dark:#B94F09; --ink:#172033; }
        * { box-sizing:border-box; }
        body {
            min-height:100vh; margin:0; font-family:'Inter',sans-serif; color:var(--ink);
            background:
                radial-gradient(circle at 12% 18%, rgba(227,114,22,.14), transparent 24rem),
                radial-gradient(circle at 88% 82%, rgba(37,99,235,.10), transparent 22rem),
                #f4f6fa;
        }
        .auth-shell { min-height:100vh; display:grid; grid-template-columns:minmax(0,1.05fr) minmax(380px,.95fr); }
        .auth-aside {
            position:relative; overflow:hidden; display:flex; flex-direction:column; justify-content:space-between;
            padding:clamp(32px,6vw,72px); color:#fff;
            background:linear-gradient(145deg,#1f2937 0%,#111827 55%,#202938 100%);
        }
        .auth-aside::after {
            content:''; position:absolute; width:420px; height:420px; right:-210px; bottom:-230px;
            border:70px solid rgba(227,114,22,.28); border-radius:50%;
        }
        .brand { display:flex; align-items:center; gap:12px; position:relative; z-index:1; font-size:1.1rem; font-weight:700; }
        .brand img { width:42px; height:42px; object-fit:contain; }
        .aside-content { max-width:560px; position:relative; z-index:1; }
        .aside-content h1 { font-size:clamp(2.4rem,5vw,4.6rem); line-height:.98; letter-spacing:-.05em; margin:0 0 24px; }
        .aside-content p { max-width:480px; color:#cbd5e1; font-size:1.05rem; line-height:1.7; }
        .feature-row { display:flex; gap:10px; flex-wrap:wrap; margin-top:28px; }
        .feature-pill { padding:8px 12px; border:1px solid rgba(255,255,255,.12); border-radius:999px; color:#e2e8f0; background:rgba(255,255,255,.06); font-size:.82rem; }
        .auth-main { display:flex; align-items:center; justify-content:center; padding:32px; }
        .login-card { width:100%; max-width:440px; }
        .login-card h2 { font-size:2rem; letter-spacing:-.04em; margin:0 0 8px; }
        .login-card > p { color:#667085; margin-bottom:28px; }
        .form-label { font-size:.85rem; font-weight:600; color:#344054; margin-bottom:8px; }
        .form-control {
            min-height:48px; border:1px solid #d7dde7; border-radius:12px; padding:.75rem 1rem;
            font-size:.95rem; box-shadow:none; transition:.18s ease;
        }
        .form-control:focus { border-color:var(--brand-primary); box-shadow:0 0 0 4px rgba(227,114,22,.11); }
        .password-wrap { position:relative; }
        .password-wrap .form-control { padding-right:48px; }
        .password-toggle {
            position:absolute; right:8px; top:50%; transform:translateY(-50%); width:36px; height:36px;
            border:0; background:transparent; color:#667085; border-radius:8px;
        }
        .password-toggle:hover { background:#f2f4f7; color:var(--ink); }
        .form-check-input:checked { background-color:var(--brand-primary); border-color:var(--brand-primary); }
        .form-check-input:focus { box-shadow:0 0 0 4px rgba(227,114,22,.11); border-color:var(--brand-primary); }
        .btn-primary {
            min-height:50px; border:0; border-radius:12px; background:linear-gradient(135deg,var(--brand-primary),#cf5d0a);
            font-weight:700; box-shadow:0 10px 20px rgba(227,114,22,.18); transition:.18s ease;
        }
        .btn-primary:hover { transform:translateY(-1px); background:linear-gradient(135deg,#f07f23,#c95107); box-shadow:0 14px 24px rgba(227,114,22,.24); }
        .btn-primary:disabled { transform:none; }
        .alert { border:0; border-radius:12px; background:#fff1f1; color:#b42318; }
        .register-link { color:var(--brand-primary); text-decoration:none; font-weight:700; }
        .register-link:hover { color:var(--brand-dark); }
        @media (max-width:900px) {
            .auth-shell { grid-template-columns:1fr; }
            .auth-aside { display:none; }
            .auth-main { background:linear-gradient(180deg,#fff 0%,#f4f6fa 100%); }
        }
        @media (max-width:480px) { .auth-main { align-items:flex-start; padding:64px 20px 32px; } }
    </style>
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-aside">
            <div class="brand"><img src="/logo.png" alt="Bittigerverse"> Bittigerverse</div>
            <div class="aside-content">
                <h1>Manage smarter. Trade faster.</h1>
                <p>One secure workspace for Bybit advertisements, marketplace monitoring, and payment automation.</p>
                <div class="feature-row">
                    <span class="feature-pill"><i class="bi bi-shield-check me-1"></i> Secure access</span>
                    <span class="feature-pill"><i class="bi bi-lightning-charge me-1"></i> Live automation</span>
                    <span class="feature-pill"><i class="bi bi-grid me-1"></i> Clear dashboard</span>
                </div>
            </div>
            <small class="text-white-50">&copy; {{ date('Y') }} Bittigerverse</small>
        </aside>

        <main class="auth-main">
            <div class="login-card">
                <div class="d-flex d-md-none align-items-center gap-2 mb-5">
                    <img src="/logo.png" alt="Bittigerverse" width="38" height="38">
                    <strong>Bittigerverse</strong>
                </div>
                <h2>Welcome back</h2>
                <p>Sign in to continue to your workspace.</p>

                <div id="alertBox" class="alert d-none p-3" role="alert"></div>

                <form id="loginForm">
                    <div class="mb-3">
                        <label class="form-label" for="email">Email address</label>
                        <input id="email" type="email" class="form-control" name="email" placeholder="name@example.com" required autofocus autocomplete="email">
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label" for="password">Password</label>
                        </div>
                        <div class="password-wrap">
                            <input id="password" type="password" class="form-control" name="password" placeholder="Enter your password" required autocomplete="current-password">
                            <button type="button" class="password-toggle" data-target="password" aria-label="Show password" title="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label small" for="remember">Keep me signed in</label>
                        </div>
                        <!-- 
                        <a href="/register" class="register-link small">Create account</a> !-->
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                        <span id="buttonText">Sign in</span>
                        <span class="spinner-border spinner-border-sm d-none ms-2" id="btnSpinner" aria-hidden="true"></span>
                    </button>
                </form>
            </div>
        </main>
    </div>

    <script>
        document.querySelectorAll('.password-toggle').forEach(button => {
            button.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
                this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                this.title = show ? 'Hide password' : 'Show password';
            });
        });

        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const spinner = document.getElementById('btnSpinner');
            const alertBox = document.getElementById('alertBox');

            btn.disabled = true;
            spinner.classList.remove('d-none');
            alertBox.classList.add('d-none');

            try {
                const res = await fetch('/', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(Object.fromEntries(new FormData(this)))
                });

                const data = await res.json();
                if (res.ok) {
                    window.location.href = data.redirect;
                    return;
                }

                alertBox.textContent = data.errors
                    ? Object.values(data.errors).flat().join(' ')
                    : 'Invalid credentials provided.';
                alertBox.classList.remove('d-none');
            } catch (error) {
                alertBox.textContent = 'Unable to connect. Please try again.';
                alertBox.classList.remove('d-none');
            } finally {
                btn.disabled = false;
                spinner.classList.add('d-none');
            }
        });
    </script>
</body>
</html>