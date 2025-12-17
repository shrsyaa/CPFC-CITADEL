<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Akun Pending</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    @font-face{
      font-family:"CircularStd";
      src:url("../font/CircularStdBook.otf") format("opentype");
      font-weight:400;
      font-style:normal;
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      background:#f6f6f8;
      font-family:"CircularStd",sans-serif;
    }

    .wrap{width:100%; padding:24px; display:flex; justify-content:center}
    .card{
      width:min(760px,100%);
      background:#fff;
      border-radius:20px;
      padding:28px 30px;
      box-shadow:0 18px 40px rgba(0,0,0,.10);
      display:flex;
      gap:18px;
      align-items:flex-start;
    }

    .ic{
      width:56px;height:56px;
      border-radius:14px;
      display:flex;align-items:center;justify-content:center;
      background:rgba(45,42,108,.12);
      color:#2D2A6C;
      flex:0 0 auto;
      font-size:22px;
    }

    h1{margin:0 0 6px; font-size:22px; font-weight:700; color:#111827; line-height:1.25}
    p{margin:0 0 14px; color:#6b7280; font-size:14px; line-height:1.6}

    .note{
      margin:0 0 18px;
      padding:14px 16px;
      border-radius:14px;
      background:#f3f4f6;
      color:#374151;
      font-size:13px;
      line-height:1.6;
    }

    .actions{display:flex; gap:12px; flex-wrap:wrap; align-items:center}

    .btn{
      border:none;
      border-radius:14px;
      padding:12px 16px;
      font-weight:600;
      cursor:pointer;
      transition:.2s;
      display:inline-flex;
      align-items:center;
      gap:8px;
      font-family:"CircularStd",sans-serif;
      font-size:14px;
    }
    .primary{background:#2D2A6C; color:#fff}
    .primary:hover{transform:translateY(-1px)}
    .ghost{background:#fff; color:#2D2A6C; border:1px solid rgba(45,42,108,.25)}
    .ghost:hover{background:rgba(45,42,108,.06)}

    .brand{
      margin-top:14px;
      display:flex;
      align-items:center;
      gap:10px;
      color:#9ca3af;
      font-size:12px;
    }
    .brand img{width:26px;height:26px;border-radius:6px;object-fit:contain}

    @media(max-width:520px){
      .card{flex-direction:column; padding:22px; gap:14px}
      h1{font-size:20px}
    }
  </style>
</head>

<body>
  <div class="wrap">
    <div class="card">
      <div class="ic"><i class="fa-solid fa-clock"></i></div>

      <div>
        <h1>Akun kamu masih pending</h1>
        <p>Akun kamu sudah terdaftar, tapi belum diizinkan masuk ke dashboard.</p>

        <div class="note">
          Silakan tunggu persetujuan dari <b>Superadmin</b>. Kalau ini darurat, hubungi tim admin untuk percepatan approval.
        </div>

        <div class="actions">
          <button class="btn primary" onclick="goLogin()">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Login
          </button>
        </div>

        <div class="brand">
          <img src="../img/kai-logo.jpg" alt="Logo" onerror="this.style.display='none'">
          <span>CPFC Citadel • Status: Pending</span>
        </div>
      </div>
    </div>
  </div>

  <script src="../js/auth.js"></script>
  <script>
    function logout(){
      localStorage.removeItem("session");
      location.href = "../login.html";
    }
    function goLogin(){
      location.href = "../login.html";
    }
  </script>
</body>
</html>
