<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CPFC Citadel — Authenticator Verification</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  >
  <link rel="icon" type="image/png" href="img/kai-logo.jpg" />
</head>
<body class="bg-gray-50">
  <div class="min-h-screen flex">

    <!-- Left Column -->
    <div class="hidden lg:block lg:w-1/2 relative">
      <div class="absolute inset-0 flex items-center justify-center bg-white">
        <img src="img/kai-logo.jpg" class="max-w-xs">
      </div>
    </div>

    <!-- Right Column -->
    <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 sm:p-12 lg:p-20">
      <div class="w-full max-w-md">
        <div class="bg-gray-200 p-8 rounded-xl shadow-md text-center">

          <h1 class="text-2xl font-bold text-gray-900 mb-3">
            Authenticator Verification
          </h1>

          <p class="text-gray-600 text-sm mb-6">
            Masukkan 6-digit kode dari Google Authenticator di perangkat Anda.
          </p>

          <!-- OTP Inputs -->
          <div class="flex justify-center space-x-3 mb-6">
            <input type="text" maxlength="1" class="auth-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500">
            <input type="text" maxlength="1" class="auth-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500">
            <input type="text" maxlength="1" class="auth-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500">
            <input type="text" maxlength="1" class="auth-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500">
            <input type="text" maxlength="1" class="auth-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500">
            <input type="text" maxlength="1" class="auth-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500">
          </div>

          <button
            id="verifyBtn"
            class="mt-4 w-full py-3 rounded-lg bg-blue-600 text-white text-sm hover:bg-blue-700 transition">
            Verify & Continue
          </button>

          <p id="errorMsg" class="text-red-500 text-sm mt-4 hidden">
            Kode salah, coba lagi.
          </p>

          <div class="mt-6 text-xs">
            <a href="{{ route('mfa.choose') }}" class="text-blue-600 hover:text-blue-700">
              Ganti Metode Verifikasi
            </a>
          </div>

        </div>
      </div>
    </div>

  </div>

<script>
  const inputs = document.querySelectorAll(".auth-input");
  const verifyBtn = document.getElementById("verifyBtn");
  const errorMsg = document.getElementById("errorMsg");

  // Auto move cursor
  inputs.forEach((input, i) => {
    input.addEventListener("input", () => {
      if (input.value && i < inputs.length - 1) inputs[i + 1].focus();
    });
  });

  verifyBtn.addEventListener("click", () => {
    const code = Array.from(inputs).map(i => i.value).join("");

    if (code === "654321") {
      window.location.href = "dashboard/index.html";
    } else {
      errorMsg.classList.remove("hidden");
    }
  });
</script>

</body>
</html>
