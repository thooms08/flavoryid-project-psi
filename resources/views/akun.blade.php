<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Demo | Flavory.id</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('logo-192.png') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('logo-192.png') }}">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #fff7ed; }
        ::-webkit-scrollbar-thumb { background: #fb923c; border-radius: 10px; }
    </style>
</head>
<body class="bg-orange-50 text-slate-800 antialiased min-h-screen flex flex-col items-center justify-center py-8">

    <div class="w-full max-w-md md:max-w-xl px-4 md:px-6">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 md:w-14 md:h-14 bg-orange-500 rounded-2xl shadow-lg mb-3 overflow-hidden">
                <img src="{{ asset('logo-192.png') }}" alt="Logo Flavory.id" class="w-full h-full object-cover">
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-orange-600 tracking-tight">
                Flavory<span class="text-slate-900">.id</span>
            </h1>
        </div>

        <div class="glass-effect rounded-[2rem] md:rounded-3xl shadow-2xl overflow-hidden border border-white">
            <div class="p-6 md:p-8 space-y-6">

                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-xl md:text-2xl font-bold text-slate-900">Akun Demo</h2>
                    <p class="text-slate-500 text-xs md:text-sm mt-1">
                        Pilih peran akses di bawah untuk mencoba fitur dashboard Flavory.id.
                    </p>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 md:p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-sm">
                                <i class="bi bi-pc-display-horizontal"></i>
                            </span>
                            <h3 class="text-sm md:text-base font-bold text-slate-900 tracking-wide">AKUN KASIR</h3>
                        </div>
                    </div>

                    <ul class="space-y-2.5 pt-1">
                        <li class="flex items-center justify-between bg-white border border-slate-200 rounded-xl px-3.5 py-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <i class="bi bi-person text-slate-400 text-sm"></i>
                                <span class="text-xs md:text-sm text-slate-600">
                                    Username: <a class="font-semibold text-slate-900 select-all">kasir-flavory</a>
                                </span>
                            </div>
                            <button type="button" onclick="salinTeks(this, 'kasir-flavory')"
                                class="text-xs font-semibold text-orange-600 hover:text-orange-700 bg-orange-50 hover:bg-orange-100 px-3 py-1.5 rounded-lg transition-all flex items-center gap-1 flex-shrink-0">
                                <i class="bi bi-clipboard"></i> <span>Salin</span>
                            </button>
                        </li>

                        <li class="flex items-center justify-between bg-white border border-slate-200 rounded-xl px-3.5 py-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <i class="bi bi-key text-slate-400 text-sm"></i>
                                <span class="text-xs md:text-sm text-slate-600">
                                    Password: <a class="font-semibold text-slate-900 select-all">password123</a>
                                </span>
                            </div>
                            <button type="button" onclick="salinTeks(this, 'password123')"
                                class="text-xs font-semibold text-orange-600 hover:text-orange-700 bg-orange-50 hover:bg-orange-100 px-3 py-1.5 rounded-lg transition-all flex items-center gap-1 flex-shrink-0">
                                <i class="bi bi-clipboard"></i> <span>Salin</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 md:p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-orange-500 text-white flex items-center justify-center text-sm shadow-sm shadow-orange-200">
                                <i class="bi bi-shop"></i>
                            </span>
                            <h3 class="text-sm md:text-base font-bold text-slate-900 tracking-wide">AKUN OWNER</h3>
                        </div>
                    </div>

                    <ul class="space-y-2.5 pt-1">
                        <li class="flex items-center justify-between bg-white border border-slate-200 rounded-xl px-3.5 py-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <i class="bi bi-person text-slate-400 text-sm"></i>
                                <span class="text-xs md:text-sm text-slate-600">
                                    Username: <a class="font-semibold text-slate-900 select-all">owner-flavory</a>
                                </span>
                            </div>
                            <button type="button" onclick="salinTeks(this, 'owner-flavory')"
                                class="text-xs font-semibold text-orange-600 hover:text-orange-700 bg-orange-50 hover:bg-orange-100 px-3 py-1.5 rounded-lg transition-all flex items-center gap-1 flex-shrink-0">
                                <i class="bi bi-clipboard"></i> <span>Salin</span>
                            </button>
                        </li>

                        <li class="flex items-center justify-between bg-white border border-slate-200 rounded-xl px-3.5 py-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <i class="bi bi-key text-slate-400 text-sm"></i>
                                <span class="text-xs md:text-sm text-slate-600">
                                    Password: <a class="font-semibold text-slate-900 select-all">password123</a>
                                </span>
                            </div>
                            <button type="button" onclick="salinTeks(this, 'password123')"
                                class="text-xs font-semibold text-orange-600 hover:text-orange-700 bg-orange-50 hover:bg-orange-100 px-3 py-1.5 rounded-lg transition-all flex items-center gap-1 flex-shrink-0">
                                <i class="bi bi-clipboard"></i> <span>Salin</span>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <p class="text-slate-400 text-[9px] md:text-[10px] font-medium tracking-[0.2em] uppercase">
                &copy; {{ date('Y') }} Flavory.id. All Rights Reserved.
            </p>
        </div>

    </div>

    <script>
        function salinTeks(btn, teks) {
            navigator.clipboard.writeText(teks).then(() => {
                const label = btn.querySelector('span');
                const icon = btn.querySelector('i');
                label.textContent = 'Tersalin';
                icon.className = 'bi bi-check2';
                btn.classList.remove('bg-orange-50', 'text-orange-600');
                btn.classList.add('bg-orange-500', 'text-white');

                setTimeout(() => {
                    label.textContent = 'Salin';
                    icon.className = 'bi bi-clipboard';
                    btn.classList.remove('bg-orange-500', 'text-white');
                    btn.classList.add('bg-orange-50', 'text-orange-600');
                }, 1500);
            });
        }
    </script>
</body>
</html>