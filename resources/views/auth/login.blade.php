<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
      <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />

</head>
<body class="min-h-screen flex items-center justify-center bg-green-100">

  <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6">
    <div class="text-center">
      <img src="https://cdn2.iconfinder.com/data/icons/muslim-part-1-basic/32/06_-_muslim_masjid_pray_1-512.png"
           alt="Your Company"
           class="mx-auto h-10 w-auto">
      <h2 class="mt-6 text-2xl font-bold text-gray-900">Sign in to your account</h2>
    </div>

    <form action="/login" method="POST" class="mt-6 space-y-6">
      @csrf
      <!-- Email -->
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
        <input id="email" name="email" type="email" required
          class="mt-2 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 sm:text-sm">
      </div>

      <!-- Password -->
      <div>
        <div class="flex items-center justify-between">
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        </div>
        <input id="password" name="password" type="password" required
          class="mt-2 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 sm:text-sm">
      </div>

      <!-- Button -->
      <button type="submit"
        class="w-full flex justify-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">
        Sign in
      </button>
    </form>

    <!-- Sign up link -->
    <p class="mt-6 text-center text-sm text-gray-600">
      Not a member?
      <a href="/register" class="font-semibold text-green-600 hover:text-green-500">Create an account</a>
    </p>
  </div>

</body>
</html>
