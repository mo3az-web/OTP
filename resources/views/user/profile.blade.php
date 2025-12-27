<!-- resources/views/user/profile.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-purple-600 to-indigo-700 flex items-center justify-center">

  <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8 space-y-6">
    <h1 class="text-3xl font-bold text-center text-gray-900">User Profile</h1>
    <p class="text-center text-gray-500">Welcome to your dashboard!</p>

    <div class="space-y-4">
      <!-- Name -->
      <div class="flex flex-col">
        <span class="text-gray-600 font-medium">Name</span>
        <div class="px-4 py-3 rounded-xl bg-gray-900/10 border border-gray-300">{{ Auth::user()->name }}</div>
      </div>

      <!-- Email -->
      <div class="flex flex-col">
        <span class="text-gray-600 font-medium">Email</span>
        <div class="px-4 py-3 rounded-xl bg-gray-900/10 border border-gray-300">{{ Auth::user()->email }}</div>
      </div>

      <!-- Verified Status -->

    </div>
    <!-- Edit Profile Button -->
    <a href="{{ route('profile.edit') }}"
       class="block w-full text-center py-3 rounded-2xl
              bg-indigo-600 text-white font-semibold
              hover:bg-indigo-500 transition">
        Edit Profile
    </a>

    <!-- Logout Button -->
    <form action="{{ route('logout') }}" method="POST" class="mt-4">
      @csrf
      <button type="submit"
        class="w-full py-3 rounded-2xl bg-purple-700 text-white font-semibold hover:bg-purple-600 transition">
        Logout
      </button>
    </form>

  </div>

</body>
</html>
