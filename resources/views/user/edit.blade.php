<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-purple-600 to-indigo-700 flex items-center justify-center">

<div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-center mb-6">Edit Profile</h1>

    @if(session('success'))
        <p class="text-green-600 text-center mb-4">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul class="text-red-600 text-sm mb-4">
            @foreach($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf

        <input
            type="text"
            name="name"
            value="{{ $user->name }}"
            placeholder="Name"
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500"
            required
        >

        <input
            type="email"
            name="email"
            value="{{ $user->email }}"
            placeholder="Email"
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="New password (optional)"
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500"
        >

        <input
            type="password"
            name="password_confirmation"
            placeholder="Confirm new password"
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500"
        >

        <button
            type="submit"
            class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition">
            Save Changes
        </button>
    </form>
</div>

</body>
</html>
