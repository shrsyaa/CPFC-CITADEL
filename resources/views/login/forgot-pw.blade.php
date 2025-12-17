<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CPFC Citadel — Forgot Password</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/png" href="img/kai-logo.jpg" />
</head>

<body class="bg-gray-50">
  <div class="min-h-screen flex">

    <!-- Left Column -->
    <div class="hidden lg:block lg:w-1/2 relative">
      <div class="absolute inset-0 flex items-center justify-center bg-white">
        <img src="img/kai-logo.jpg" alt="Logo KAI" class="max-w-xs">
      </div>
    </div>

    <!-- Right Column -->
    <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 sm:p-12 lg:p-20">
      <div class="w-full max-w-md">

        <div class="bg-gray-200 p-8 rounded-xl shadow-md">
          <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">Forgot Password</h1>
          <p class="text-sm text-gray-600 text-center mb-6">
            Enter your registered email address and we’ll send you a link to reset your password.
          </p>

          <form id="forgotForm" class="space-y-6">

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <input
                  id="email"
                  type="email"
                  required
                  placeholder="Enter your email"
                  class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                >
              </div>
              <p class="mt-1 text-xs text-gray-500">
                Make sure this email is already registered
              </p>
              <p id="errorMsg" class="text-red-500 text-xs mt-1 hidden">
                Please enter a valid email address
              </p>
            </div>

            <button
              type="submit"
              class="w-full flex justify-center items-center py-3 px-4 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition"
            >
              <i class="fas fa-paper-plane mr-2"></i>
              Send OTP
            </button>

          </form>

          <div class="mt-6 text-center text-sm">
            <a href="/" class="text-blue-600 hover:text-blue-700 font-medium">Back to Login</a>
          </div>

        </div>

      </div>
    </div>

  </div>

  <script>
    document.getElementById("forgotForm").addEventListener("submit", async function(e) {
      e.preventDefault();

      const email = document.getElementById("email").value;

      try {
        const response = await fetch("http://127.0.0.1:8000/api/send-otp", {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              "Accept": "application/json"
            },
          body: JSON.stringify({ email })
        });




        const result = await response.json();

        if (!response.ok) {
          alert("❌ " + (result.message || "Error sending OTP"));
          return;
        }

        alert("📩 " + result.message);

        // 🔥 Gunakan redirect dari controller
        window.location.href = result.redirect;

      } catch (error) {
        console.error(error);
        alert("❌ Terjadi kesalahan jaringan.");
      }
    });
  </script>

</body>
</html>
