<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CPFC Citadel — Verifikasi via WhatsApp/SMS</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/png" href="img/kai-logo.jpg" />
</head>

<body class="bg-gray-100">
  <div class="min-h-screen flex">

    <!-- Left Logo -->
    <div class="hidden lg:block lg:w-1/2 relative bg-white">
      <div class="absolute inset-0 flex items-center justify-center">
        <img src="img/kai-logo.jpg" class="max-w-xs">
      </div>
    </div>

    <!-- Right Content -->
    <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 sm:p-12 lg:p-20">
      <div class="w-full max-w-md">
        <div class="bg-gray-200 p-8 rounded-xl shadow-md text-center">

          <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Verifikasi WhatsApp / SMS
          </h1>

          <p id="phoneInfo" class="text-gray-600 text-sm mb-6">
            Kode telah dikirim ke: +62 ••••
          </p>

          <!-- OTP Inputs -->
          <div class="flex justify-center space-x-3 mb-6">
            <input type="text" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg">
            <input type="text" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg">
            <input type="text" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg">
            <input type="text" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg">
            <input type="text" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg">
            <input type="text" maxlength="1" class="otp-input w-10 h-12 text-center border border-gray-300 rounded-lg">
          </div>

          <p id="errorMsg" class="text-red-500 text-sm mb-4 hidden">
            Kode salah, coba lagi.
          </p>

          <button
            id="verifyBtn"
            class="w-full py-3 rounded-lg bg-green-600 text-white text-sm hover:bg-green-700 transition">
            Verify & Continue
          </button>

          <p class="text-xs text-gray-600 mt-5">
            Tidak menerima kode?
          </p>

          <button
            id="resendBtn"
            class="mt-2 w-full py-2 text-xs rounded-lg bg-white border border-gray-300 hover:bg-gray-100 transition text-gray-700">
            Kirim Ulang Kode (30s)
          </button>

          <div class="mt-6 text-xs">
            <a href="mfa-choice.html" class="text-green-700 hover:text-green-800">
              &larr; Pilih Metode Lain
            </a>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- POPUP MODAL -->
  <div id="methodModal"
       class="hidden fixed inset-0 bg-black/40 flex items-center justify-center">
    <div class="bg-white p-5 rounded-lg w-64 text-center shadow-lg">
      <h2 class="font-semibold text-gray-800 mb-3">Kirim ulang via:</h2>
      <div class="flex flex-col space-y-2">
        <button id="viaWA"
          class="py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">
          WhatsApp
        </button>
        <button id="viaSMS"
          class="py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
          SMS
        </button>
      </div>
    </div>
  </div>

<script>
  const inputs = document.querySelectorAll(".otp-input");
  const verifyBtn = document.getElementById("verifyBtn");
  const resendBtn = document.getElementById("resendBtn");
  const errorMsg = document.getElementById("errorMsg");
  const methodModal = document.getElementById("methodModal");
  const viaWA = document.getElementById("viaWA");
  const viaSMS = document.getElementById("viaSMS");
  const phoneInfo = document.getElementById("phoneInfo");

  let sendMethod = "WhatsApp"; // default

  // Auto move input
  inputs.forEach((input, i) => {
    input.addEventListener("input", () => {
      input.value = input.value.replace(/[^0-9]/g, "");
      if (input.value && i < inputs.length - 1) inputs[i + 1].focus();
    });
    input.addEventListener("keydown", (e) => {
      if (e.key === "Backspace" && !input.value && i > 0) inputs[i - 1].focus();
    });
  });

  // Verify
  verifyBtn.addEventListener("click", () => {
    const code = Array.from(inputs).map(i => i.value).join("");
    if (code === "654321") {
      window.location.href = "dashboard/index.html";
    } else {
      errorMsg.classList.remove("hidden");
    }
  });

  // Resend Timer
  let timer = 30;
  let countdown;

  const startTimer = () => {
    resendBtn.disabled = true;
    countdown = setInterval(() => {
      timer--;
      resendBtn.textContent = `Kirim Ulang Kode (${timer}s)`;

      if (timer <= 0) {
        clearInterval(countdown);
        resendBtn.disabled = false;
        resendBtn.textContent = "Kirim Ulang Kode";
        timer = 30;
      }
    }, 1000);
  };

  // Open selection modal
  resendBtn.addEventListener("click", () => {
    methodModal.classList.remove("hidden");
  });

  // Handle WA
  viaWA.addEventListener("click", () => {
    sendMethod = "WhatsApp";
    phoneInfo.textContent = `Kode dikirim via WhatsApp ke: +62 ••••`;
    methodModal.classList.add("hidden");
    startTimer();
  });

  // Handle SMS
  viaSMS.addEventListener("click", () => {
    sendMethod = "SMS";
    phoneInfo.textContent = `Kode dikirim via SMS ke: +62 ••••`;
    methodModal.classList.add("hidden");
    startTimer();
  });

  // Auto-run first timer
  startTimer();
</script>

</body>
</html>
