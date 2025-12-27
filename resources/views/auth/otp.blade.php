<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OTP Verification</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 flex items-center justify-center">

  <div class="w-full max-w-sm bg-white rounded-3xl shadow-2xl p-8 space-y-6">

    <!-- Title -->
    <div class="text-center space-y-2">
      <h1 class="text-3xl font-extrabold text-gray-900">Verify your account</h1>
      <p class="text-gray-500 text-sm">
        Enter the 6-digit code sent to your email
      </p>
    </div>

    <!-- OTP Form -->
    <form method="POST" action="{{ route('otp.verify') }}" class="space-y-6">
      @csrf

      <div class="flex justify-center gap-2">
        @for ($i = 0; $i < 6; $i++)
          <input
            type="text"
            maxlength="1"
            inputmode="numeric"
            class="otp-input w-12 h-14 text-center text-2xl font-semibold
                   border border-gray-300 rounded-xl
                   focus:outline-none focus:ring-2 focus:ring-purple-600
                   transition"
          >
        @endfor
      </div>

      <input type="hidden" name="otp" id="otp">

      <button
        type="submit"
        class="w-full py-3 rounded-xl bg-purple-700 text-white font-semibold
               hover:bg-purple-600 active:scale-95 transition">
        Verify Code
      </button>
    </form>

    <!-- Resend -->
    <form method="POST" action="{{ route('otp.resend') }}" class="text-center">
      @csrf
      <button
        type="submit"
        class="text-sm text-purple-700 font-semibold hover:underline">
        Resend code
      </button>
    </form>

  </div>

  <!-- Script -->
  <script>
    const inputs = document.querySelectorAll('.otp-input');
    const otpHidden = document.getElementById('otp');

    inputs.forEach((input, index) => {
      input.addEventListener('input', () => {
        input.value = input.value.replace(/[^0-9]/g, '');

        if (input.value && inputs[index + 1]) {
          inputs[index + 1].focus();
        }

        otpHidden.value = Array.from(inputs).map(i => i.value).join('');
      });

      input.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && !input.value && inputs[index - 1]) {
          inputs[index - 1].focus();
        }
      });
    });
  </script>

</body>
</html>
