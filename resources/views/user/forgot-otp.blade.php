<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify OTP</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-purple-600 to-indigo-700 flex items-center justify-center">

  <div class="w-full max-w-sm bg-white rounded-3xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-center text-gray-900 mb-2">Verify OTP</h1>
    <p class="text-center text-gray-500 mb-6">
      Enter the 6-digit code sent to your email
    </p>

    {{-- Messages --}}
    @if(session('success'))
        <p class="text-green-600 text-center mb-4">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p class="text-red-600 text-center mb-4">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ route('forgot.password.otp.verify') }}" class="space-y-4">
        @csrf

        <input
            type="text"
            name="otp"
            maxlength="6"
            placeholder="Enter OTP"
            required
            class="w-full px-4 py-2 text-center tracking-widest text-lg border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
        >

        <button
            type="submit"
            class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition"
        >
            Verify OTP
        </button>
    </form>

    {{-- Resend OTP --}}
    <form method="POST" action="{{ route('forgot.password.send') }}" class="mt-4">
        @csrf
        <button
            type="submit"
            class="w-full text-sm text-purple-700 font-semibold hover:underline"
        >
            Resend OTP
        </button>
    </form>

    <p class="text-center text-gray-500 mt-4">
        Back to 
        <a href="{{ route('signin.page') }}" class="text-purple-700 font-semibold hover:underline">
            Sign In
        </a>
    </p>
  </div>

</body>
</html>
