<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Login - Penyelaras Jawatankuasa FSKTM UTHM</title>
  
  <!-- Font & icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body { height: 100%; }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #003c8f 0%, #4a90d9 100%);
      color: #0b1726;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      -webkit-font-smoothing: antialiased;
    }
    .login-container {
      max-width: 450px;
      width: 100%;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 18px 50px rgba(3,20,40,0.45);
      overflow: hidden;
    }
    .card-header {
      background: #fff;
      padding: 35px 30px 25px;
      text-align: center;
      border-bottom: 2px solid #f0f0f0;
    }
    .card-header img.logo {
      height: 70px;
      margin-bottom: 15px;
    }
    .card-header h3 {
      color: #003c8f;
      font-weight: 700;
      margin-bottom: 4px;
    }
    .card-header p {
      font-size: 14px;
      color: #666;
      margin: 0;
    }
    .role-badges {
      margin-top: 12px;
    }
    .role-badges span {
      display: inline-block;
      background: #e8f0fe;
      padding: 4px 16px;
      border-radius: 20px;
      font-size: 0.75rem;
      color: #003c8f;
      font-weight: 600;
      border: 1px solid #d0dcec;
      margin: 2px 4px;
    }
    .card-body {
      padding: 30px;
      background: #fff;
    }
    .form-label {
      font-weight: 600;
      color: #1a2a4a;
      font-size: 0.9rem;
    }
    .form-control {
      border-radius: 10px;
      padding: 12px 15px;
      border: 2px solid #e8edf5;
      transition: all 0.3s;
      font-size: 0.95rem;
    }
    .form-control:focus {
      border-color: #0066cc;
      box-shadow: 0 0 0 0.2rem rgba(0,102,204,0.15);
    }
    .input-group .form-control {
      border-radius: 10px 0 0 10px;
      border-right: none;
    }
    .input-group .btn-outline-secondary {
      border-radius: 0 10px 10px 0;
      border: 2px solid #e8edf5;
      border-left: none;
      background: #fff;
      color: #666;
    }
    .input-group .btn-outline-secondary:hover {
      background: #f0f4ff;
    }
    .btn-login {
      background: linear-gradient(135deg, #003c8f 0%, #0066cc 100%);
      border: none;
      border-radius: 10px;
      padding: 14px;
      font-weight: 700;
      font-size: 16px;
      color: white;
      width: 100%;
      transition: all 0.3s;
      letter-spacing: 0.5px;
    }
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0,60,143,0.4);
    }
    .alert {
      border-radius: 10px;
      font-size: 14px;
    }
    .forgot-link {
      color: #0066cc;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
    }
    .forgot-link:hover {
      text-decoration: underline;
    }
    hr {
      border-color: #e8edf5;
      opacity: 0.5;
    }
    @media (max-width: 420px) {
      .card-header {
        padding: 25px 20px;
      }
      .card-body {
        padding: 25px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="card-header">
      <!-- Gantikan src dengan logo UTHM yang betul -->
      <img src="images/logo-uthm-web.png" alt="UTHM Logo" class="logo">
      <h3>Penyelaras Jawatankuasa</h3>
      <p>FSKTM, Universiti Tun Hussein Onn Malaysia</p>
      <div class="role-badges">
      
      </div>
    </div>

    <div class="card-body">
      @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-1"></i> 
          {{ $errors->first() }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-1"></i> 
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label"><i class="fas fa-envelope me-1" style="color:#003c8f;"></i> Emel</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="nama@uthm.edu.my" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label"><i class="fas fa-lock me-1" style="color:#003c8f;"></i> Kata Laluan</label>
          <div class="input-group">
            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata laluan" required>
            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
              <i class="fas fa-eye" id="toggleIcon"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-login">
          <i class="fas fa-sign-in-alt me-2"></i> Log Masuk
        </button>
      </form>

      <hr class="my-4">
      <div class="text-center">
        <a href="#" class="forgot-link">Lupa Kata Laluan?</a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const toggleIcon = document.getElementById('toggleIcon');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    }
  </script>
</body>
</html>