<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pustaka Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-dark: #213244;  
            --primary-blue: #2a4d87;  
            --accent-blue: #6b8bb9;   
            --light-blue: #a3c9f1;    
            --bg-light: #f8fafc;
        }

        body {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }

        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            overflow: hidden;
            background: #ffffff;
        }

        /* Dekorasi Stripe Logo */
        .logo-header {
            display: flex;
            justify-content: center;
            gap: 4px;
            margin-bottom: 20px;
        }
        .stripe {
            width: 12px;
            height: 35px;
            border-radius: 2px;
        }

        .card-body {
            padding: 40px 30px;
        }

        h4 {
            color: var(--primary-dark);
            font-weight: 700;
            letter-spacing: -0.5px;
            text-transform: uppercase;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary-dark);
        }

        .form-control {
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background-color: var(--bg-light);
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(42, 77, 135, 0.2);
            border-color: var(--primary-blue);
        }

        .btn-primary {
            background-color: var(--primary-blue);
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 10px;
            font-size: 0.9rem;
        }

        .demo-box {
            background: #f1f5f9;
            border-radius: 10px;
            padding: 10px;
            font-size: 0.75rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-6 col-lg-4">
                <div class="card login-card">
                    <div class="card-body">
                        <div class="logo-header">
                            <div class="stripe" style="background-color: #2a4d87;"></div>
                            <div class="stripe" style="background-color: #213244;"></div>
                            <div class="stripe" style="background-color: #6b8bb9;"></div>
                            <div class="stripe" style="background-color: #a3c9f1;"></div>
                        </div>

                        <div class="text-center mb-4">
                            <h4>PUSTAKA DIGITAL</h4>
                            <p class="text-muted small">Masuk untuk mengelola perpustakaan</p>
                        </div>

                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> 
                                <?php 
                                    if ($_GET['error'] == 'empty') echo "Harap isi semua bidang!";
                                    elseif ($_GET['error'] == 'wrong') echo "Kredensial tidak valid!";
                                ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form action="proses/login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="admin / petugas" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mb-3">MASUK SEKARANG</button>
                        </form>
                        
                        <div class="demo-box text-center">
                            <strong>Akses Demo:</strong><br>
                            admin / admin123 • petugas / petugas123
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>