<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CPFC Citadel — Pilih Metode Verifikasi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  >
  <link rel="icon" type="image/png" href="img/kai-logo.jpg" />
</head>

<body class="bg-gray-50">
  <div class="min-h-screen flex">

    <!-- Left Side Logo -->
    <div class="hidden lg:block lg:w-1/2 relative">
      <div class="absolute inset-0 flex items-center justify-center bg-white">
        <img src="img/kai-logo.jpg" class="max-w-xs">
      </div>
    </div>

    <!-- Right Content -->
    <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 sm:p-12 lg:p-20">
      <div class="w-full max-w-lg">
        <div class="bg-gray-200 p-8 rounded-xl shadow-md">

          <!-- Email display -->
          <p id="emailInfo" class="text-xs text-gray-500 mb-2"></p>

          <!-- <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Pilih Metode Verifikasi
          </h1>

          <p class="text-gray-600 text-sm mb-6">
            Untuk keamanan akun CPFC Citadel, silakan pilih metode verifikasi.
          </p> -->

          <div class="grid gap-4">

            <!-- Authenticator -->
            <!-- <div class="bg-white rounded-lg border border-gray-300 p-4
                        flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

              <div class="flex items-start gap-3">
                <i class="fas fa-mobile-screen text-xl text-blue-600 mt-1"></i>

                <div>
                  <h2 class="font-semibold text-gray-900 text-sm">
                    Authenticator App (Disarankan)
                  </h2>
                  <p class="text-xs text-gray-600 mt-1">
                    Aplikasi seperti Google Authenticator / Microsoft Authenticator.
                  </p>
                  <ul class="text-[11px] text-gray-500 mt-2 list-disc list-inside">
                    <li>Keamanan tertinggi</li>
                    <li>Tidak tergantung sinyal</li>
                  </ul>
                </div>
              </div>

              <button
                id="useAuthBtn"
                class="w-full sm:w-auto px-4 py-2 text-xs font-medium rounded-lg
                       bg-blue-600 text-white hover:bg-blue-700 transition"
              >
                <i class="fas fa-shield-halved mr-2 text-[11px]"></i>
                Gunakan Authenticator
              </button>
            </div> -->

            <!-- OTP Email -->
            <div class="bg-white rounded-lg border border-gray-300 p-4
                        flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

              <div class="flex items-start gap-3">
                <i class="fas fa-envelope-open-text text-xl text-indigo-500 mt-1"></i>

                <div>
                  <h2 class="font-semibold text-gray-900 text-sm">
                    OTP via Email
                  </h2>
                  <p class="text-xs text-gray-600 mt-1">
                    Kode akan dikirim ke email setiap login.
                  </p>
                  <ul class="text-[11px] text-gray-500 mt-2 list-disc list-inside">
                    <li>Mudah digunakan</li>
                    <li>Cocok untuk pengguna baru</li>
                  </ul>
                </div>
              </div>

              <button
                id="useOtpBtn"
                class="w-full sm:w-auto px-4 py-2 text-xs font-medium rounded-lg
                       bg-indigo-600 text-white hover:bg-indigo-700 transition"
              >
                <i class="fas fa-key mr-2 text-[11px]"></i>
                Gunakan OTP Email
              </button>
            </div>

            <!-- OTP WhatsApp / SMS -->
            <!-- <div class="bg-white rounded-lg border border-gray-300 p-4
                        flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

              <div class="flex items-start gap-3">
                <i class="fas fa-comment-dots text-xl text-green-600 mt-1"></i>

                <div>
                  <h2 class="font-semibold text-gray-900 text-sm">
                    OTP via WhatsApp / SMS
                  </h2>
                  <p class="text-xs text-gray-600 mt-1">
                    Kode dikirim ke nomor HP Anda melalui WhatsApp atau SMS.
                  </p>
                  <ul class="text-[11px] text-gray-500 mt-2 list-disc list-inside">
                    <li>Realtime — cepat diterima</li>
                    <li>Praktis untuk pengguna mobile</li>
                  </ul>
                </div>
              </div>

              <button
                id="useWaBtn"
                class="w-full sm:w-auto px-4 py-2 text-xs font-medium rounded-lg
                       bg-green-600 text-white hover:bg-green-700 transition">
                <i class="fas fa-sms mr-2 text-[11px]"></i>
                Gunakan WhatsApp / SMS
              </button>
            </div>

          </div> -->

          <!-- Footnote -->
          <!-- <p class="text-[11px] text-gray-500 mt-4">
            Metode dapat diubah kembali di pengaturan keamanan akun.
          </p> -->
         

          <!-- Back -->
          <div class="mt-6 text-center text-xs">
            <a href="\" class="text-blue-600 hover:text-blue-700 font-medium">
              &larr; Kembali ke Login
            </a>
          </div>

        </div>
      </div>
    </div>

  </div>

<script>
  const emailInfo = document.getElementById("emailInfo");
  const email = localStorage.getItem("loginEmail") || "";

  if (email) emailInfo.textContent = `Masuk sebagai: ${email}`;

  // 1. Authenticator → redirect
  // document.getElementById("useAuthBtn").addEventListener("click", () => {
  //   window.location.href = "{{ route('auth.login') }}";
  // });

  // 2. OTP Email → kirim OTP + redirect
  document.getElementById("useOtpBtn").addEventListener("click", async () => {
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
        window.location.href = `/otp-login?email=${encodeURIComponent(email)}`;
      } else {
        alert(result.message || "Gagal mengirim OTP.");
      }

    } catch (error) {
      console.error(error);
      alert("Terjadi kesalahan jaringan.");
    }
  });

  // 3. WhatsApp / SMS → redirect
//   document.getElementById("useWaBtn").addEventListener("click", async () => {
//   try {
//     const response = await fetch("/send-wa-otp", {
//       method: "POST",
//       headers: {
//         "Content-Type": "application/json",
//         "Accept": "application/json",
//       },
//       body: JSON.stringify({ email })
//     });

//     const result = await response.json();

//     if (response.ok) {
//       window.location.href = `/otp-wa?phone=${result.phone}`;
//     } else {
//       alert(result.message || "Gagal mengirim OTP WhatsApp.");
//     }

//   } catch (error) {
//     console.error(error);
//     alert("Terjadi kesalahan jaringan.");
//   }
// });

</script>




</body>
</html>
