<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Dashboard' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  @livewireStyles
</head>

<body class="bg-gray-100 font-sans flex">

  <!-- SIDEBAR -->
  <aside class="w-64 bg-white shadow-lg h-screen fixed top-0 left-0 flex flex-col">
    <div class="p-4 text-2xl font-bold text-red-600 border-b border-gray-200">
      My Dashboard
    </div>
    <nav class="flex-1 p-4 space-y-2">
      <a href="{{ route('dashboard') }}" class="block py-2 px-3 rounded hover:bg-red-100 text-gray-700">🏠 Dashboard</a>
      <a href="{{ route('products') }}" class="block py-2 px-3 rounded hover:bg-red-100 text-gray-700">📦 Produk</a>
      <a href="/orders" class="block py-2 px-3 rounded hover:bg-red-100 text-gray-700">🧾 Pesanan</a>
      <a href="/users" class="block py-2 px-3 rounded hover:bg-red-100 text-gray-700">👥 Pengguna</a>
    </nav>
    <div class="p-4 border-t border-gray-200">
      <button class="w-full bg-red-500 text-white py-2 rounded hover:bg-red-600 transition">
        Logout
      </button>
    </div>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="ml-64 w-full min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6">
      <h1 class="text-lg font-semibold text-gray-700">{{ $title ?? 'Dashboard' }}</h1>

      <div class="flex items-center gap-4">
        <input
          type="text"
          placeholder="Cari sesuatu..."
          class="border rounded-lg px-3 py-1 focus:ring-2 focus:ring-red-400 outline-none"
        >

        <div class="flex items-center gap-2">
          <img src="https://ui-avatars.com/api/?name=Fajar+Herlambang" alt="User Avatar" class="w-8 h-8 rounded-full">
          <span class="text-gray-700 font-medium">Fajar</span>
        </div>
      </div>
    </header>

    <!-- CONTENT AREA -->
    <section class="flex-1 p-8">
      {{ $slot }}
    </section>

  </main>

  @livewireScripts
</body>
</html>
