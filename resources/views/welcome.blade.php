<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Minimal Landing</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-violet-600 via-purple-600 to-indigo-700 flex flex-col justify-between">

  <!-- Top Text -->
  <div class="pt-24 text-center">
    <h1 class="text-3xl font-semibold text-white tracking-wide">
      Welcome
    </h1>
  </div>

  <!-- Bottom Button -->
  <div class="p-6">
   <a href="{{ route('signin') }}"
   class="block w-full py-4 rounded-2xl bg-white text-purple-700 text-lg font-semibold shadow-lg text-center hover:opacity-90 transition">
  Let’s Get Started
</a>

  </div>

</body>
</html>