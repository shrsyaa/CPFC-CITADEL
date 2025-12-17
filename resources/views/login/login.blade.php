@extends('layouts.login-layout')

@section('title', 'Login — CPFC Citadel')

@section('content')
<div class="bg-gray-200 p-8 rounded-xl shadow-md">
    <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">
      Login to your account
    </h1>

    <!-- Error Modal -->
    <div id="errorModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg shadow-lg max-w-sm w-full p-6 relative">
        <button
          onclick="document.getElementById('errorModal').classList.add('hidden')"
          class="absolute top-3 right-3 text-gray-400 hover:text-gray-600"
        >
          <i class="fas fa-times"></i>
        </button>

        <div class="flex items-center space-x-3">
          <div class="bg-red-100 text-red-600 p-3 rounded-full">
            <i class="fas fa-exclamation-circle text-2xl"></i>
          </div>
          <div>
            <h2 class="text-lg font-semibold text-gray-900">Login Failed</h2>
            <p id="errorText" class="text-sm text-gray-600">
              Invalid email or password.
            </p>
          </div>
        </div>

        <div class="mt-6 flex justify-end">
          <button
            onclick="document.getElementById('errorModal').classList.add('hidden')"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
          >
            Try Again
          </button>
        </div>
      </div>
    </div>

    <!-- Login Form -->
    <form class="space-y-6" onsubmit="handleLogin(event)">
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
          Email address
        </label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="fas fa-envelope text-gray-400"></i>
          </div>
          <input
            id="email"
            name="email"
            type="email"
            autocomplete="off"
            required
            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
          >
        </div>
        <p class="mt-1 text-xs text-gray-500">Enter your registered email address</p>
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
          Password
        </label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="fas fa-lock text-gray-400"></i>
          </div>
          <input
            id="password"
            name="password"
            type="password"
            autocomplete="current-password"
            required
            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
          >
        </div>
        <p class="mt-1 text-xs text-gray-500">Password must be at least 6 characters</p>
      </div>

      <div class="flex items-center justify-between">
        <div class="flex items-center">
          <input
            id="remember-me"
            name="remember-me"
            type="checkbox"
            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
          >
          <label for="remember-me" class="ml-2 block text-sm text-gray-700">Remember me</label>
        </div>
      </div>

      <button
        type="submit"
        class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition"
      >
        <i class="fas fa-sign-in-alt mr-2"></i>
        Login
      </button>
    </form>

    <div class="mt-6 text-center space-y-2 text-sm">
      <a href="{{ route('reset.password') }}" class="block text-blue-600 hover:text-blue-700 font-medium">
        Forgot password?
      </a>
      <p class="text-gray-600">
        Don’t have an account?
        <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700">
          Sign up
        </a>
      </p>
    </div>
</div>

<script>
  function hideModal() {
    document.getElementById('errorModal').classList.add('hidden');
  }

  // ================================
  // LOGIN FUNCTION — FIXED
  // ================================
  async function handleLogin(event) {
    event.preventDefault();

    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    try {
      const response = await fetch("/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": "{{ csrf_token() }}"
    },
    credentials: "same-origin", // ⬅️ WAJIB
    body: JSON.stringify({ email, password })
});


      const data = await response.json();

      if (!response.ok) {
        document.getElementById("errorText").innerText = data.message || "Login gagal.";
        document.getElementById("errorModal").classList.remove("hidden");
        return;
      }

      // 🔥 FIX: Simpan email untuk MFA
      localStorage.setItem("loginEmail", email);

      // Simpan token API
      localStorage.setItem("token", data.token);

      // Redirect ke MFA Choice
      window.location.href = "{{ route('mfa.choose') }}";

    } catch (error) {
      document.getElementById("errorText").innerText = "Server error. Please try again.";
      document.getElementById("errorModal").classList.remove('hidden');
    }
  }
</script>

@endsection
