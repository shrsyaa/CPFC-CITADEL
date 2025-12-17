<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CPFC Citadel — Login OTP Verification</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  >
  <link rel="icon" type="image/png" href="img/kai-logo.jpg" />
</head>
<body class="bg-gray-50">
  <div class="min-h-screen flex">
    <!-- Left Column - Logo -->
    <div class="hidden lg:block lg:w-1/2 relative">
      <div class="absolute inset-0 flex items-center justify-center bg-white">
        <img
          src="img/kai-logo.jpg"
          alt="Logo KAI"
          class="max-w-xs"
        >
      </div>
    </div>

    <!-- Right Column - OTP Form -->
    <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 sm:p-12 lg:p-20">
      <div class="w-full max-w-md">
        <div class="bg-gray-200 p-8 rounded-xl shadow-md text-center">
          <p id="emailInfo" class="text-xs text-gray-500 mb-2"></p>

          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            OTP Verification
          </h1>
          <p class="text-gray-600 text-sm mb-6">
            Masukkan 6-digit kode OTP yang kami kirimkan ke email Anda untuk menyelesaikan proses login.
          </p>

          <!-- OTP Inputs -->
          <div class="flex justify-center space-x-3 mb-3">
            <input type="password" inputmode="numeric" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
            <input type="password" inputmode="numeric" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
            <input type="password" inputmode="numeric" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
            <input type="password" inputmode="numeric" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
            <input type="password" inputmode="numeric" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
            <input type="password" inputmode="numeric" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
          </div>

          <button type="button" id="toggleOtp" class="text-xs font-medium text-blue-600 hover:text-blue-700 mb-4">
            <i class="fas fa-eye mr-1"></i> Show code
          </button>

          <!-- Timer + Resend -->
          <div class="flex items-center justify-center gap-2 text-xs text-gray-600 mb-4">
            <span>Sisa waktu:</span>
            <span id="timer" class="text-blue-600 font-semibold">01:00</span>
          </div>

          <button
            id="resendBtn"
            disabled
            class="text-xs font-medium text-blue-600 hover:text-blue-700 disabled:opacity-40"
          >
            Kirim ulang kode
          </button>

          <!-- Verify -->
          <button
            id="verifyBtn"
            class="mt-6 w-full flex justify-center items-center py-3 px-4 rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition"
          >
            <i class="fas fa-check-circle mr-2 text-xs"></i>
            Verify &amp; Continue
          </button>

          <!-- Error Message -->
          <p id="errorMsg" class="text-red-500 text-sm mt-4 hidden">
            Kode tidak valid, silakan coba lagi.
          </p>

          <!-- Footer Links -->
          <div class="mt-6 text-center text-xs">
            <a href="{{ route('mfa.choose') }}" class="text-blue-600 hover:text-blue-700 font-medium">
              Ganti metode verifikasi
            </a>
            <span class="text-gray-400 mx-1">•</span>
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">
              Kembali ke login
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
<script>
  const otpInputs = document.querySelectorAll(".otp-input");
  const verifyBtn = document.getElementById("verifyBtn");
  const errorMsg = document.getElementById("errorMsg");
  const resendBtn = document.getElementById("resendBtn");
  const timerDisplay = document.getElementById("timer");
  const emailInfo = document.getElementById("emailInfo");

  // Ambil email dari localStorage
  const email = localStorage.getItem("loginEmail") || "";
  if (email) {
    emailInfo.textContent = `Masuk sebagai: ${email}`;
  }

  // Auto next / prev input
  otpInputs.forEach((input, i) => {
    input.addEventListener("input", (e) => {
      e.target.value = e.target.value.replace(/[^0-9]/g, "");
      if (e.target.value && i < otpInputs.length - 1) otpInputs[i + 1].focus();
    });

    input.addEventListener("keydown", (e) => {
      if (e.key === "Backspace" && !e.target.value && i > 0) {
        otpInputs[i - 1].focus();
      }
    });
  });

  // ================================
  // 🔥 VERIFY OTP (REAL API)
  // ================================
  verifyBtn.addEventListener("click", async () => {
    const otp = Array.from(otpInputs).map(i => i.value).join("");

    errorMsg.classList.add("hidden");

    if (otp.length !== 6) {
      errorMsg.textContent = "Harap isi semua 6 digit kode.";
      errorMsg.classList.remove("hidden");
      return;
    }

    try {
      const response = await fetch("http://127.0.0.1:8000/api/verify-otp", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "Accept": "application/json",
        },
        body: JSON.stringify({ email, otp })
      });

      const result = await response.json();

      if (response.ok) {
        // OTP valid → redirect ke dashboard
        window.location.href = "/dashboard";
      } else {
        errorMsg.textContent = result.message || "Kode OTP salah.";
        errorMsg.classList.remove("hidden");
      }

    } catch (error) {
      errorMsg.textContent = "Terjadi kesalahan jaringan.";
      errorMsg.classList.remove("hidden");
    }
  });
let otpVisible = false;
    toggleOtp.addEventListener("click", () => {
      otpVisible = !otpVisible;
      otpInputs.forEach(inp => inp.type = otpVisible ? "text" : "password");
      toggleOtp.innerHTML = otpVisible
        ? `<i class="fas fa-eye-slash mr-1"></i> Hide code`
        : `<i class="fas fa-eye mr-1"></i> Show code`;
    });
  // ================================
  // TIMER
  // ================================
  let timeLeft = 60;
  let intervalId = null;

  function startTimer() {
    timeLeft = 60;
    resendBtn.disabled = true;
    updateTimerText();

    intervalId = setInterval(() => {
      timeLeft--;
      updateTimerText();

      if (timeLeft <= 0) {
        clearInterval(intervalId);
        resendBtn.disabled = false;
      }
    }, 1000);
  }

  function updateTimerText() {
    const minutes = String(Math.floor(timeLeft / 60)).padStart(2, "0");
    const seconds = String(timeLeft % 60).padStart(2, "0");
    timerDisplay.textContent = `${minutes}:${seconds}`;
  }

  startTimer();

  // ================================
  // 🔥 RESEND OTP (REAL API)
  // ================================
  resendBtn.addEventListener("click", async () => {
    resendBtn.disabled = true;
    errorMsg.classList.add("hidden");

    try {
      const response = await fetch("http://127.0.0.1:8000/api/send-otp", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "Accept": "application/json",
        },
        body: JSON.stringify({ email })
      });

      const result = await response.json();

      if (response.ok) {
        startTimer();
      } else {
        alert(result.message || "Gagal mengirim ulang OTP.");
      }

    } catch (error) {
      alert("Terjadi kesalahan jaringan.");
    }
  });
</script>

  
</body>
</html>
