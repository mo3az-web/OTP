<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verification</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-purple-600 to-indigo-700 flex items-center justify-center">

  <div class="w-full max-w-sm bg-white rounded-3xl shadow-lg p-8 space-y-6">
    <h1 class="text-3xl font-bold text-center text-gray-900">OTP Verification</h1>
    <p class="text-center text-gray-500">Enter the 4-digit code sent to your email</p>


<form method="POST" action="{{ route('otp.verify') }}">
    @csrf
    <div class="flex justify-between gap-2">
        <input type="text" maxlength="1" class="otp-input w-16 h-16 text-center text-2xl border rounded-xl">
        <input type="text" maxlength="1" class="otp-input w-16 h-16 text-center text-2xl border rounded-xl">
        <input type="text" maxlength="1" class="otp-input w-16 h-16 text-center text-2xl border rounded-xl">
        <input type="text" maxlength="1" class="otp-input w-16 h-16 text-center text-2xl border rounded-xl">
    </div>
    <input type="hidden" name="otp" id="otp">
    <button type="submit"
        class="w-full py-3 rounded-2xl bg-purple-700 text-white font-semibold hover:bg-purple-600 transition">
        Verify OTP
    </button>
</form>

<form method="POST" action="{{ route('otp.resend') }}">
    @csrf
    <button type="submit">resend</button>
</form>

<script>
const inputs = document.querySelectorAll('.otp-input');
const otpHidden = document.getElementById('otp');

inputs.forEach((input, index) => {
    input.addEventListener('input', () => {
        if (input.value.length === 1 && inputs[index+1]) {
            inputs[index+1].focus();
        }
        otpHidden.value = Array.from(inputs).map(i => i.value).join('');
    });
});
</script>


    <p class="text-center text-gray-500">
      Didn't receive the code? <a href="#" class="text-purple-700 font-semibold hover:underline">Resend</a>
    </p>
  </div>

</body>
</html>
