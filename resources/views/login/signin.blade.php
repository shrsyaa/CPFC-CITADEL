@extends('layouts.login-layout')

@section('title', 'Sign Up — CPFC Citadel')

@section('content')

<div class="bg-gray-200 p-8 rounded-xl shadow-md">

    <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">
        Create your account
    </h1>

    <form action="{{ route('register.store') }}" method="POST" class="space-y-6">
        @csrf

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
                   placeholder="Enter your email"
                  class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                />
              </div>
               <p class="mt-1 text-xs text-gray-500">
                Use a valid and active email address
              </p>
            </div>

            <!-- Full Name -->
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                Full Name
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-user text-gray-400"></i>
                </div>
                <input
                  id="name"
                  name="name"
                  type="text"
                  autocomplete="name"
                  required
                  placeholder="Enter your full name"
                  class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                />
              </div>
            </div>
            <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
              NO. WhatsAPP / SMS
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-phone text-gray-400"></i>
              </div>
              <input
                id="phone"
                name="phone"
                type="text"
                required
                placeholder="Contoh: 62812xxxxxxx"
                class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
              >
              </div>
              <p class="mt-1 text-xs text-gray-500">
                Use international format (start with 62)
              </p>
            </div>


            <!-- Password -->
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
                  autocomplete="new-password"
                  required
                  placeholder="Create a password"
                  class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                />
              </div>
              <p class="mt-1 text-xs text-gray-500">
                Password must be at least 6 characters
              </p>
            </div>

            <!-- Confirm Password -->
            <div>
              <label for="confirm-password" class="block text-sm font-medium text-gray-700 mb-1">
                Confirm Password
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input
                  id="password_confirmation"
                  name="password_confirmation"
                  type="password"
                  required
                  placeholder="Repeat your password"
                  class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg"
                />

              </div>
            </div>
            

        <button type="submit" class="w-full py-3 bg-blue-600 text-white rounded-lg">
            <i class="fas fa-user-plus mr-1"></i> Sign Up
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-gray-600">
        Already have an account?
        <a href="/" class="text-blue-600 font-medium">Login here</a>
    </div>

</div>

@endsection
