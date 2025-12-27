<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-purple-600 to-indigo-700 flex items-center justify-center">

  <div class="w-full max-w-sm bg-white rounded-3xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-center text-gray-900 mb-2">
      Reset Password
    </h1>
    <p class="text-center text-gray-500 mb-6">
      Enter your new password
    </p>

    @if(session('error'))
        <p class="text-red-600 text-center mb-4">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ route('reset.password.update') }}" class="space-y-4">
        @csrf

        <input
            type="password"
            name="password"
            placeholder="New password"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg
                   focus:outline-none focus:ring-2 focus:ring-purple-500"
        >

        <input
            type="password"
            name="password_confirmation"
            placeholder="Confirm password"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg
                   focus:outline-none focus:ring-2 focus:ring-purple-500"
        >

        <button
            type="submit"
            class="w-full bg-purple-600 text-white py-2 rounded-lg
                   hover:bg-purple-700 transition"
        >
            Update Password
        </button>
    </form>

    <p class="text-center text-gray-500 mt-4">
        Back to
        <a href="{{ route('signin.page') }}"
           class="text-purple-700 font-semibold hover:underline">
           Sign In
        </a>
    </p>
  </div>

</body>
</html>
