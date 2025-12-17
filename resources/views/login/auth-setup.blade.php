<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CPFC Citadel — Setup Authenticator</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/png" href="img/kai-logo.jpg" />
</head>
<body class="bg-gray-50">
  <div class="min-h-screen flex">

    <!-- Left -->
    <div class="hidden lg:block lg:w-1/2 relative">
      <div class="absolute inset-0 flex items-center justify-center bg-white">
        <img src="img/kai-logo.jpg" class="max-w-xs">
      </div>
    </div>

    <!-- Right -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-12">
      <div class="w-full max-w-lg">
        <div class="bg-gray-200 p-8 rounded-xl shadow-md">

          <h1 class="text-2xl font-bold text-gray-900 mb-3">
            Setup Authenticator
          </h1>

          <p class="text-gray-600 text-sm mb-6">
            Scan QR code berikut menggunakan Google Authenticator atau aplikasi TOTP lainnya.
          </p>

          <!-- Dummy QR -->
          <div class="flex justify-center mb-4">
            <img src="img/dummy-qr.png" class="w-40 h-40 border rounded-lg bg-white">
          </div>

          <!-- Secret Key -->
          <div class="bg-white p-3 rounded-lg border text-center mb-6">
            <p class="text-xs text-gray-500">Secret Key:</p>
            <p class="font-mono text-sm font-semibold">JBSWY3DPEHPK3PXP</p>
          </div>

          <p class="text-sm text-gray-600 mb-4">
            Setelah menambahkan, masukkan 6-digit kode dari aplikasi untuk verifikasi.
          </p>

          <!-- Verify Code -->
          <input
            id="codeInput"
            maxlength="6"
            class="w-full mb-4 px-3 py-2 border rounded-lg text-center text-lg"
            placeholder="Masukkan kode (contoh: 654321)"
          >

          <button
            id="verifyBtn"
            class="w-full py-3 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition">
            Verify & Activate
          </button>

          <p id="errorMsg" class="text-red-500 text-sm mt-4 hidden">
            Kode salah, coba lagi.
          </p>

        </div>
      </div>
    </div>

  </div>

<script>
  const verifyBtn = document.getElementById("verifyBtn");
  const errorMsg = document.getElementById("errorMsg");
  const codeInput = document.getElementById("codeInput");

  verifyBtn.addEventListener("click", () => {
    if (codeInput.value === "654321") {
      localStorage.setItem("mfaMethod", "auth");
      alert("Authenticator berhasil diaktifkan!");
      window.location.href = "auth-login.html";
    } else {
      errorMsg.classList.remove("hidden");
    }
  });
</script>

</body>
</html>
