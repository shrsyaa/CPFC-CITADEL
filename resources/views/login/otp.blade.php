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
  <<div class="min-h-screen flex">
    <!-- Left -->
    <div class="hidden lg:block lg:w-1/2 relative">
      <div class="absolute inset-0 flex items-center justify-center bg-white">
        <img src="img/kai-logo.jpg" alt="Logo KAI" class="max-w-xs">
      </div>
    </div>

    <!-- Right -->
    <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 sm:p-12 lg:p-20">
      <div class="w-full max-w-md">
        <div class="bg-gray-200 p-8 rounded-xl shadow-md text-center">
          <h1 class="text-2xl font-bold text-gray-900 mb-3">Verify Your Email</h1>

          <p id="emailInfo" class="text-gray-600 text-sm mb-6">
            Enter the 6-digit code we sent to your email.
          </p>

          <!-- OTP Inputs (masked like password) -->
          <div class="flex justify-center items-center space-x-3 mb-3">
            <input type="password" inputmode="numeric" maxlength="1"
              class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
            <input type="password" inputmode="numeric" maxlength="1"
              class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
            <input type="password" inputmode="numeric" maxlength="1"
              class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
            <input type="password" inputmode="numeric" maxlength="1"
              class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
            <input type="password" inputmode="numeric" maxlength="1"
              class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
            <input type="password" inputmode="numeric" maxlength="1"
              class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-lg font-medium">
          </div>

          <!-- Show/Hide OTP -->
          <button type="button" id="toggleOtp" class="text-sm text-blue-600 hover:text-blue-700 mb-6">
            <i class="fas fa-eye mr-1"></i> Show code
          </button>

          <!-- Timer -->
          <div class="text-sm text-gray-600 mb-2">
            <span id="timer" class="text-blue-600 font-semibold">01:00</span> until resend
          </div>

          <!-- Resend -->
          <button id="resendBtn" disabled
            class="text-blue-600 hover:text-blue-700 text-sm font-medium disabled:opacity-40">
            Resend Code
          </button>

          <!-- Verify -->
          <button id="verifyBtn"
            class="mt-6 w-full flex justify-center items-center py-3 px-4 rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition">
            <i class="fas fa-check-circle mr-2"></i> Verify Code
          </button>

          <!-- Error -->
          <p id="errorMsg" class="text-red-500 text-sm mt-4 hidden">Invalid code, please try again.</p>

          <!-- Footer -->
          <div class="mt-6 text-center text-sm">
            <a href="login.html" class="text-blue-600 hover:text-blue-700 font-medium">Back to Login</a>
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

  // Ambil email dari URL
  const email = new URLSearchParams(window.location.search).get("email");

  if (email) {
    emailInfo.textContent = `Kode dikirim ke: ${email}`;
  } else {
    emailInfo.textContent = "Email tidak ditemukan.";
  }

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

  // =====================================================================
  // VERIFY OTP (Hubungkan ke Laravel /api/verify-otp)
  // =====================================================================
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

      if (!response.ok) {
        errorMsg.textContent = result.message || "Kode OTP salah.";
        errorMsg.classList.remove("hidden");
        return;
      }

      // OTP benar → redirect ke halaman reset password
      window.location.href = `/reset-password-form?email=${email}`;

    } catch (error) {
      console.error(error);
      errorMsg.textContent = "Terjadi kesalahan jaringan.";
      errorMsg.classList.remove("hidden");
    }
  });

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
        timerDisplay.textContent = "00:00";
        resendBtn.disabled = false;
      }
    }, 1000);
  }
  let otpVisible = false;
    toggleOtp.addEventListener("click", () => {
      otpVisible = !otpVisible;
      otpInputs.forEach(inp => inp.type = otpVisible ? "text" : "password");

      toggleOtp.innerHTML = otpVisible
        ? `<i class="fas fa-eye-slash mr-1"></i> Hide code`
        : `<i class="fas fa-eye mr-1"></i> Show code`;
    });

  function updateTimerText() {
    const minutes = String(Math.floor(timeLeft / 60)).padStart(2, "0");
    const seconds = String(timeLeft % 60).padStart(2, "0");
    timerDisplay.textContent = `${minutes}:${seconds}`;
  }

  startTimer();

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
        // Mulai ulang timer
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
