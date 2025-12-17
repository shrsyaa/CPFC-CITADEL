<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CPFC Citadel — Reset Password</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  >
  <link rel="icon" type="image/png" href="img/kai-logo.jpg" />
</head>
<body class="bg-gray-50">
  <div class="min-h-screen flex">

    <div class="hidden lg:block lg:w-1/2 relative">
      <div class="absolute inset-0 flex items-center justify-center bg-white">
        <img
          src="/img/kai-logo.jpg"
          alt="Logo KAI"
          class="max-w-xs"
        >
      </div>
    </div>

    <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 sm:p-12 lg:p-20">
      <div class="w-full max-w-md">
        <div class="bg-gray-200 p-8 rounded-xl shadow-md">
          <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">
            Reset Your Password
          </h1>
          <p class="text-gray-600 text-sm text-center mb-6">
            Please enter your new password below.
          </p>

          <form id="resetForm" class="space-y-6">

           
            <input type="hidden" id="email" value="{{ request('email') }}">

            <div>
              <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                New Password
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input
                  id="password"
                  type="password"
                  required
                  placeholder="Enter new password"
                  class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                >
              </div>
              <p class="mt-1 text-xs text-gray-500">
                Password must be at least 6 characters
              </p>
              <p id="pwError" class="mt-1 text-xs text-red-500 hidden">
                Password minimal 6 karakter.
              </p>
            </div>

            <div>
              <label for="confirm-password" class="block text-sm font-medium text-gray-700 mb-1">
                Confirm Password
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input
                  id="confirm-password"
                  type="password"
                  required
                  placeholder="Confirm new password"
                  class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                >
              </div>
              <
            </div>

            <button
              type="submit"
              class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition"
            >
              <i class="fas fa-unlock-alt mr-2"></i>
              Reset Password
            </button>
          </form>

          <div class="mt-6 text-center text-sm">
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">
              Back to Login
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
  document.getElementById("resetForm").addEventListener("submit", async function (e) {
      e.preventDefault();

      const pw = document.getElementById("password").value;
      const cpw = document.getElementById("confirm-password").value;
      const email = document.getElementById("email").value;

      // Validate password match
      if (pw !== cpw) {
          alert("Passwords do not match!");
          return;
      }

      // Send to backend API
      const response = await fetch("/api/reset-password", {
          method: "POST",
          headers: {
              "Content-Type": "application/json"
          },
          body: JSON.stringify({
              email: email,
              new_password: pw
          })
      });

      const result = await response.json();

      if (response.ok) {
          alert("Password berhasil direset!");
          window.location.href = "/";
      } else {
          alert("Gagal mereset password: " + result.message);
      }
  });
  </script>
</body>
</html>
