<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EventHub</title>
    <!-- Memanggil File Bootstrap 5 Asli Lokal -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #e0f2fe !important; 
        }
        
        .input-group-text-custom {
            background: transparent !important;
            border-left: none !important;
            border-color: #dee2e6 !important;
            cursor: pointer;
        }
        .input-password-custom {
            border-right: none !important;
        }
        .input-password-custom:focus {
            border-color: #dee2e6 !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body class="d-flex align-items-center vh-100">

    <div class="container" style="max-width: 420px;">
        <div class="card p-4 shadow border-0 border-top border-primary border-5 rounded-3 bg-white">
            
            <!-- LOGO TIKET MIRING -->
            <div class="text-center text-primary mb-3">
                <svg xmlns="http://w3.org" width="55" height="55" fill="currentColor" class="bi bi-ticket-perforated-fill text-primary" viewBox="0 0 16 16" style="transform: rotate(-15deg); filter: drop-shadow(0px 4px 6px rgba(13, 110, 253, 0.2));">
                    <path d="M0 4.5A1.5 1.5 0 0 1 1.5 3h13A1.5 1.5 0 0 1 16 4.5V6a.5.5 0 0 1-.5.5 1.5 1.5 0 0 0 0 3 .5.5 0 0 1 .5.5v1.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 11.5V10a.5.5 0 0 1 .5-.5 1.5 1.5 0 0 0 0-3A.5.5 0 0 1 0 6zm4-1v1h1v-1zm1 3v1h1v-1zm7 0v1h1v-1zm-3 3v1h1v-1zm-3 0v1h1v-1zm-1-3v1h1v-1zm8 3v1h1v-1zm-9 3v1h1v-1zm5-9v1h1v-1zm1 3v1h1v-1z"/>
                </svg>
            </div>
            
            <h3 class="text-center fw-bold text-dark mb-1">EventHub Portal</h3>
            <p class="text-center text-muted small mb-4">Silakan login untuk mengelola pendaftaran event</p>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger py-2 text-center small mb-3" role="alert"><?= $error; ?></div>
            <?php endif; ?>
            
            <form action="index.php?action=login_process" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Username</label>
                    <input type="text" name="username" class="form-control bg-light border-light-subtle" placeholder="Masukkan username" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Password</label>
                    <div class="input-group">
                        <input type="password" id="passwordInput" name="password" class="form-control bg-light input-password-custom border-light-subtle" placeholder="Masukkan password" required>
                        
                        <!-- Area Ikon Mata Grafis SVG Garis Tipis -->
                        <span class="input-group-text bg-light input-group-text-custom border-light-subtle" id="togglePassword">
                            <!-- SVG Mata Terbuka -->
                            <svg id="eyeOpen" xmlns="http://w3.org" width="16" height="16" fill="#495057" class="bi bi-eye" viewBox="0 0 16 16">
                                <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-1.24 1.658-3 2.812-5.168 2.812s-3.921-1.154-5.168-2.812A13 13 0 0 1 1.173 8zm10.61 0a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5"/>
                            </svg>
                            <!-- SVG Mata Tertutup (Tersembunyi Awalnya) -->
                            <svg id="eyeClose" xmlns="http://w3.org" width="16" height="16" fill="#495057" class="bi bi-eye-slash d-none" viewBox="0 0 16 16">
                                <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a10 10 0 0 0-2.79.388l.77.77c.671-.115 1.343-.158 2.02-.158 2.18 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8c-.058.087-.135.194-.225.318l1.356 1.356zM8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                                <path d="M14.85 14.85a.5.5 0 0 1-.707 0l-1.42-1.42a10 10 0 0 1-4.723 1.07C3 14.5 0 9 0 9a10 10 0 0 1 2.182-3.23l-1.332-1.332a.5.5 0 1 1 .707-.707l13.293 13.293a.5.5 0 0 1 0 .707M3.51 4.51 4.95 5.95a3.5 3.5 0 0 0 4.54 4.54l1.44 1.44a9 9 0 0 1-2.93 1.07c-2.18 0-3.921-1.154-5.168-2.812a12 12 0 0 1-1.32-2.189c.1-.144.212-.303.332-.472z"/>
                            </svg>
                        </span>
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe">
                    <label class="form-check-label small text-muted ms-1" for="rememberMe">Ingat saya</label>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm mt-2">➜ Login</button>
                
                <div class="text-center mt-4 small">
                    <span class="text-muted">Belum punya akun?</span> 
                    <a href="index.php?action=register" class="text-primary fw-bold text-decoration-none ms-1">Registrasi</a>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPT LOGIKA SWAP LOGO MATA GARIS -->
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#passwordInput');
        const eyeOpen = document.querySelector('#eyeOpen');
        const eyeClose = document.querySelector('#eyeClose');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Logika menyembunyikan/memunculkan ikon garis tipis
            if (type === 'password') {
                eyeOpen.classList.remove('d-none');
                eyeClose.classList.add('d-none');
            } else {
                eyeOpen.classList.add('d-none');
                eyeClose.classList.remove('d-none');
            }
        });
    </script>

</body>
</html>
