<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-purple-600 to-indigo-700 flex items-center justify-center">

  <div class="w-full max-w-sm bg-white rounded-3xl shadow-lg p-8 space-y-6">
    <h1 class="text-3xl font-bold text-center text-gray-900">Create Account</h1>
    <p class="text-center text-gray-500">Join us and start your journey!</p>

<form action="{{ route('signU') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
    <button type="submit">Register</button>
</form>


<p class="text-center text-gray-500 mt-4">
    Already have an account? 
    <a href="/signin" class="text-purple-700 font-semibold hover:underline">Sign In</a>
</p>
  </div>

</body>
</html>