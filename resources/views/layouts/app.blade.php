<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMSI Unigal - Keuangan Internal</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="antialiased text-slate-600">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-[#0e3a5a] text-white flex flex-col fixed h-full z-10">
            <div class="p-5 flex items-center gap-3 border-b border-blue-900/40">
                <div class="w-9 h-9 bg-amber-400 rounded-full flex items-center justify-center text-slate-900 font-bold text-lg shadow-sm">
                    <i class="bi bi-coin"></i>
                </div>
                <div>
                    <h5 class="font-bold text-sm leading-tight tracking-wide">HMSI Unigal</h5>
                    <p class="text-[11px] text-blue-200/70">Keuangan Internal</p>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-1.5 mt-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition duration-150 {{ Request::routeIs('dashboard') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-blue-100 hover:bg-blue-900/40' }}">
                    <i class="bi bi-grid-1x2-fill text-base"></i> Dashboard
                </a>
                <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition duration-150 {{ Request::routeIs('transactions.index') ? 'bg-amber-500 text-slate-900 font-semibold' : 'text-blue-100 hover:bg-blue-900/40' }}">
                    <i class="bi bi-book-half text-base"></i> Jurnal Buku Kas
                </a>
            </nav>

            <div class="p-4 border-t border-blue-900/40">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>

                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-red-200 hover:bg-red-900/20 transition duration-150">
                    <i class="bi bi-box-arrow-left text-base"></i> Logout
                </a>
            </div>
        </aside>

        <main class="flex-1 ml-64 p-8 min-h-screen">
            {{ $slot }}
        </main>
    </div>

</body>
</html>