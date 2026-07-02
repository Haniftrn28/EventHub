<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - EventHub</title>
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

    <div class="container" style="max-width: 440px;">
        <div class="card p-4 shadow border-0 border-top border-primary border-5 rounded-3 bg-white">
            
            <h3 class="text-center fw-bold text-primary mb-1">Registrasi Akun</h3>
            <p class="text-center text-muted small mb-4">Lengkapi data di bawah untuk bergabung</p>
            
            <?php if(isset($msg)): ?>
                <div class="alert alert-success py-2 text-center small mb-3" role="alert"><?= $msg; ?></div>
            <?php endif; ?>
            
            <form action="index.php?action=register_process" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control bg-light border-light-subtle" placeholder="Nama Lengkap Anda" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Nomor Induk Mahasiswa (NIM)</label>
                    <input type="number" name="id_nim" class="form-control bg-light border-light-subtle" placeholder="Contoh: 251011700443" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Username</label>
                    <input type="text" name="username" class="form-control bg-light border-light-subtle" placeholder="Buat username baru" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Password</label>
                    <div class="input-group">
                        <input type="password" id="registerPasswordInput" name="password" class="form-control bg-light input-password-custom border-light-subtle" placeholder="Buat password aman" required>
                        
                        <!-- Area Ikon Mata Garis Kustom untuk Register -->
                        <span class="input-group-text bg-light input-group-text-custom border-light-subtle" id="toggleRegisterPassword">
                            <svg id="regEyeOpen" xmlns="http://w3.org" width="16" height="16" fill="#495057" class="bi bi-eye" viewBox="0 0 16 16">
                                <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-1.24 1.658-3 2.812-5.168 2.812s-3.921-1.154-5.168-2.812A13 13 0 0 1 1.173 8zm10.61 0a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5"/>
                            </svg>
                            <svg id="regEyeClose" xmlns="http://w3.org" width="16" height="16" fill="#495057" class="bi bi-eye-slash d-none" viewBox="0 0 16 16">
                                <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a10 10 0 0 0-2.79.388l.77.77c.671-.115 1.343-.158 2.02-.158 2.18 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8c-.058.087-.135.194-.225.318l1.356 1.356zM8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                                <path d="M14.85 14.85a.5.5 0 0 1-.707 0l-1.42-1.42a10 10 0 0 1-4.723 1.07C3 14.5 0 9 0 9a10 10 0 0 1 2.182-3.23l-1.332-1.332a.5.5 0 1 1 .707-.707l13.293 13.293a.5.5 0 0 1 0 .707M3.51 4.51 4.95 5.95a3.5 3.5 0 0 0 4.54 4.54l1.44 1.44a9 9 0 0 1-2.93 1.07c-2.18 0-3.921-1.154-5.168-2.812a12 12 0 0 1-1.32-2.189c.1-.144.212-.303.332-.472z"/>
                            </svg>
                        </span>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm mt-3">Daftar Sekarang</button>
                
                <div class="text-center mt-4 small">
                    <span class="text-muted">Sudah punya akun?</span> 
                    <a href="index.php" class="text-primary fw-bold text-decoration-none ms-1">Login di sini</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const toggleRegisterPassword = document.querySelector('#toggleRegisterPassword');
        const registerPasswordInput = document.querySelector('#registerPasswordInput');
        const regEyeOpen = document.querySelector('#regEyeOpen');
        const regEyeClose = document.querySelector('#regEyeClose');

        toggleRegisterPassword.addEventListener('click', function () {
            const type = registerPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            registerPasswordInput.setAttribute('type', type);
            
            if (type === 'password') {
                regEyeOpen.classList.remove('d-none');
                regEyeClose.classList.add('d-none');
            } else {
                regEyeOpen.classList.add('d-none');
                regEyeClose.classList.remove('d-none');
            }
        });
    </script>

</body>
</html>
