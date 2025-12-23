
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-purple-600 to-indigo-700 flex items-center justify-center">

  <div class="w-full max-w-sm bg-white rounded-3xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-center text-gray-900 mb-6">Sign In</h1>
<form method="POST" action="{{ route('signin') }}" class="space-y-4">
    @csrf

    <input
        type="email"
        name="email"
        placeholder="Email"
        required
        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
    >

    <input
        type="password"
        name="password"
        placeholder="Password"
        required
        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
    >

    <div class="flex items-center gap-2">
        <input type="checkbox" name="remember" class="accent-purple-600">
        <label class="text-sm text-gray-600">تذكرني</label>
    </div>

    <button
        type="submit"
        class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition"
    >
         sign in
    </button>
</form>

    <p class="text-center text-gray-500 mt-4">
      Don't have an account? <a href={{route('signup')}} class="text-purple-700 font-semibold hover:underline">Register</a>
    </p>
  </div>

</body>
</html>