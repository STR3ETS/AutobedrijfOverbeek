<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Inloggen | Autobedrijf Overbeek</title>
  <link rel="icon" type="image/x-icon" href="/assets/favicon.png">
  <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap');
    body{font-family:'Inter Tight',ui-sans-serif,system-ui,sans-serif}
  </style>
</head>
<body class="bg-[#0D1821] min-h-dvh flex items-center justify-center px-4 py-10 antialiased">
  <div class="w-full max-w-sm">
    <img src="/assets/logo-overbeek.png" alt="Autobedrijf Overbeek" class="h-12 mx-auto mb-8">

    <form method="POST" action="{{ route('beheer.inloggen') }}" class="bg-white rounded-xl p-6 sm:p-8 shadow-xl">
      @csrf
      <h1 class="text-2xl font-bold text-[#0D1821] mb-1">Inloggen</h1>
      <p class="text-sm text-slate-500 mb-6">Beheer de occasions op de website.</p>

      @error('email')
        <p class="mb-4 rounded-md bg-red-50 ring-1 ring-red-200 text-red-800 text-sm px-3 py-2" role="alert">{{ $message }}</p>
      @enderror

      <label for="email" class="block text-sm font-semibold text-[#0D1821] mb-1">E-mailadres</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
             class="w-full rounded-md border border-slate-300 px-3 py-2.5 mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

      <label for="password" class="block text-sm font-semibold text-[#0D1821] mb-1">Wachtwoord</label>
      <input id="password" name="password" type="password" required autocomplete="current-password"
             class="w-full rounded-md border border-slate-300 px-3 py-2.5 mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

      <label class="flex items-center gap-2 text-sm text-slate-600 mb-6">
        <input type="checkbox" name="onthouden" value="1" class="size-4 rounded border-slate-300" checked>
        Ingelogd blijven op dit apparaat
      </label>

      <button class="w-full rounded-md bg-blue-500 hover:bg-blue-600 transition text-white font-semibold py-3">Inloggen</button>
    </form>

    <a href="{{ url('/') }}" class="block text-center text-sm text-white/60 hover:text-white mt-6">&larr; Terug naar de website</a>
  </div>
</body>
</html>
