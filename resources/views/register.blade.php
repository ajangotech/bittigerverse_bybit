<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account | Bittigerverse</title>
    <link rel="shortcut icon" href="/logo.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --brand:#E37216; --ink:#172033; }
        * { box-sizing:border-box; }
        body { min-height:100vh; margin:0; font-family:'Inter',sans-serif; color:var(--ink); background:#f4f6fa; }
        .auth-shell { min-height:100vh; display:grid; grid-template-columns:minmax(300px,.72fr) minmax(520px,1.28fr); }
        .auth-aside {
            position:relative; overflow:hidden; display:flex; flex-direction:column; justify-content:space-between;
            padding:clamp(32px,5vw,64px); color:#fff;
            background:linear-gradient(145deg,#1f2937 0%,#111827 58%,#202938 100%);
        }
        .auth-aside::after { content:''; position:absolute; width:380px; height:380px; left:-250px; bottom:-230px; border:64px solid rgba(227,114,22,.24); border-radius:50%; }
        .brand { display:flex; align-items:center; gap:12px; position:relative; z-index:1; font-size:1.1rem; font-weight:700; }
        .brand img { width:42px; height:42px; object-fit:contain; }
        .aside-content { position:relative; z-index:1; max-width:410px; }
        .aside-content h1 { font-size:clamp(2.2rem,4vw,3.8rem); line-height:.98; letter-spacing:-.05em; margin:0 0 20px; }
        .aside-content p { color:#cbd5e1; line-height:1.7; }
        .auth-main { display:flex; align-items:center; justify-content:center; padding:32px clamp(24px,6vw,80px); }
        .register-card { width:100%; max-width:680px; }
        .register-card h2 { font-size:2rem; letter-spacing:-.04em; margin-bottom:6px; }
        .register-card > p { color:#667085; margin-bottom:24px; }
        .section-title { display:flex; align-items:center; gap:10px; color:#344054; font-size:.78rem; font-weight:800; text-transform:uppercase; letter-spacing:.08em; margin:20px 0 10px; }
        .section-title::after { content:''; height:1px; flex:1; background:#e4e7ec; }
        .form-label { font-size:.82rem; font-weight:600; color:#344054; margin-bottom:7px; }
        .form-control { min-height:46px; border:1px solid #d7dde7; border-radius:11px; padding:.7rem .9rem; box-shadow:none; transition:.18s ease; }
        .form-control:focus { border-color:var(--brand); box-shadow:0 0 0 4px rgba(227,114,22,.11); }
        .password-wrap { position:relative; }
        .password-wrap .form-control { padding-right:48px; }
        .password-toggle { position:absolute; right:7px; top:50%; transform:translateY(-50%); width:36px; height:36px; border:0; background:transparent; color:#667085; border-radius:8px; }
        .password-toggle:hover { background:#f2f4f7; }
        .btn-primary { min-height:50px; border:0; border-radius:12px; background:linear-gradient(135deg,var(--brand),#cf5d0a); font-weight:700; box-shadow:0 10px 20px rgba(227,114,22,.16); }
        .btn-primary:hover { transform:translateY(-1px); background:linear-gradient(135deg,#f07f23,#c95107); }
        .alert { border:0; border-radius:12px; background:#fff1f1; color:#b42318; }
        .login-link { color:var(--brand); text-decoration:none; font-weight:700; }
        .login-link:hover { color:#b94f09; }
        @media (max-width:900px) { .auth-shell { grid-template-columns:1fr; } .auth-aside { display:none; } .auth-main { min-height:100vh; padding:48px 20px; } }
    </style>
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-aside">
            <div class="brand"><img src="/logo.png" alt="Bittigerverse"> Bittigerverse</div>
            <div class="aside-content">
                <h1>Build your trading workspace.</h1>
                <p>Create an account to manage ads, monitor orders, and automate recurring payment tasks.</p>
            </div>
            <small class="text-white-50">&copy; {{ date('Y') }} Bittigerverse</small>
        </aside>

        <main class="auth-main">
            <div class="register-card">
                <div class="d-flex d-md-none align-items-center gap-2 mb-4">
                    <img src="/logo.png" alt="Bittigerverse" width="38" height="38">
                    <strong>Bittigerverse</strong>
                </div>
                <h2>Create your account</h2>
                <p>Complete your profile and connect the Bybit API.</p>
                <div id="alertBox" class="alert d-none p-3" role="alert"></div>

                <form id="registerForm">
                    <div class="section-title">Profile</div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="first_name">First name</label>
                            <input id="first_name" name="first_name" class="form-control" placeholder="First name" required autocomplete="given-name">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="last_name">Last name</label>
                            <input id="last_name" name="last_name" class="form-control" placeholder="Last name" required autocomplete="family-name">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="email">Email address</label>
                            <input id="email" type="email" name="email" class="form-control" placeholder="name@example.com" required autocomplete="email">
                        </div>
                    </div>

                    <div class="section-title">Bybit connection <span class="text-muted text-lowercase fw-normal">(optional)</span></div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="bybit_api_key">API key</label>
                            <input id="bybit_api_key" name="bybit_api_key" class="form-control" placeholder="Enter API key" autocomplete="off">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="bybit_api_secret">API secret</label>
                            <div class="password-wrap">
                                <input id="bybit_api_secret" type="password" name="bybit_api_secret" class="form-control" placeholder="Enter API secret" autocomplete="new-password">
                                <button type="button" class="password-toggle" data-target="bybit_api_secret" aria-label="Show API secret"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="api_url">API URL</label>
                            <input id="api_url" type="url" name="api_url" class="form-control" placeholder="https://your-api.example.com" autocomplete="url">
                        </div>
                    </div>

                    <div class="section-title">Security</div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="password">Password</label>
                            <div class="password-wrap">
                                <input id="password" type="password" name="password" minlength="6" class="form-control" placeholder="Minimum 6 characters" required autocomplete="new-password">
                                <button type="button" class="password-toggle" data-target="password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="password_confirmation">Confirm password</label>
                            <div class="password-wrap">
                                <input id="password_confirmation" type="password" name="password_confirmation" minlength="6" class="form-control" placeholder="Repeat password" required autocomplete="new-password">
                                <button type="button" class="password-toggle" data-target="password_confirmation" aria-label="Show password"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-4" id="submitBtn">
                        <span id="buttonText">Create account</span>
                        <span class="spinner-border spinner-border-sm d-none ms-2" id="btnSpinner" aria-hidden="true"></span>
                    </button>

                    <div class="text-center mt-3 small text-muted">
                        Already have an account?
                        <a href="/" class="login-link">Sign in</a>
                    </div>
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
            });
        });

        document.getElementById('registerForm').addEventListener('submit', async function (event) {
            event.preventDefault();
            const button = document.getElementById('submitBtn');
            const spinner = document.getElementById('btnSpinner');
            const alertBox = document.getElementById('alertBox');
            button.disabled = true;
            spinner.classList.remove('d-none');
            alertBox.classList.add('d-none');

            try {
                const response = await fetch('/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(Object.fromEntries(new FormData(this)))
                });
                const data = await response.json();
                if (response.ok) {
                    window.location.href = data.redirect;
                    return;
                }
                alertBox.textContent = data.errors
                    ? Object.values(data.errors).flat().join(' ')
                    : 'Registration failed.';
                alertBox.classList.remove('d-none');
            } catch (error) {
                alertBox.textContent = 'Unable to connect. Please try again.';
                alertBox.classList.remove('d-none');
            } finally {
                button.disabled = false;
                spinner.classList.add('d-none');
            }
        });
    </script>
</body>
</html>
