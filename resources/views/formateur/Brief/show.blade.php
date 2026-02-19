<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeacherPanel - {{ $brief->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 antialiased">

<div class="flex min-h-screen">
    <aside class="w-72 bg-indigo-900 text-indigo-100 flex-shrink-0 shadow-xl min-h-screen sticky top-0">
        <div class="p-8">
            <div class="flex items-center space-x-3 mb-10">
                <div class="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center shadow-lg">
                    <span class="text-white font-bold text-xl">T</span>
                </div>
                <h2 class="text-2xl font-extrabold tracking-tight text-white">Teacher<span class="text-indigo-400">Panel</span></h2>
            </div>

            <nav class="space-y-1">
                <p class="text-xs font-semibold text-indigo-400 uppercase tracking-wider mb-4 px-3">Menu Principal</p>
                <a href="{{ route('dashboardf') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                    <span class="mr-3 text-indigo-400 group-hover:text-white">📊</span> Dashboard
                </a>
                <a href="{{ route('briefs.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 bg-indigo-800 text-white font-semibold shadow-inner">
                    <span class="mr-3">📝</span> Briefs
                </a>
                <a href="{{ route('livrables.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                    <span class="mr-3 text-indigo-400 group-hover:text-white">📤</span> Livrables
                </a>
                <a href="{{ route('debb.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                    <span class="mr-3 text-indigo-400 group-hover:text-white">💬</span> Débriefings
                </a>
                <a href="{{ route('classeF') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                    <span class="mr-3 text-indigo-400 group-hover:text-white">🏫</span> Classes
                </a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 p-10">
        <div class="max-w-5xl mx-auto">

            <div class="mb-8">
                <a href="{{ route('briefs.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 flex items-center transition-colors mb-4">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Retour à la liste
                </a>

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-black uppercase rounded-full">
                                {{ $brief->type }}
                            </span>
                            <span class="text-slate-400 text-sm italic font-medium">Sprint : {{ $brief->sprint->name }}</span>
                        </div>
                        <h1 class="text-4xl font-black text-slate-900 tracking-tight leading-tight">{{ $brief->title }}</h1>
                    </div>

                    <div class="flex items-center gap-3">
                        @if($brief->evaluation)
                        <a href="{{ route('debb.show', $brief->evaluation->id) }}"
                           class="inline-flex items-center px-6 py-4 bg-indigo-600 text-white rounded-2xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-200 active:scale-95">
                            💬 Accéder au Débriefing
                        </a>
                        @else
                        <div class="inline-flex items-center px-6 py-4 bg-slate-200 text-slate-500 rounded-2xl font-bold text-sm cursor-not-allowed italic">
                            🚫 Aucun débriefing associé
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">

                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                        <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                            <span class="w-2 h-8 bg-indigo-500 rounded-full mr-4"></span>
                            Description du projet
                        </h3>
                        <p class="text-slate-600 leading-relaxed text-lg">
                            {{ $brief->description }}
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                        <h3 class="text-xl font-bold text-slate-800 mb-6 uppercase tracking-wider text-sm">Compétences à valider</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($brief->competences as $c)
                            <div class="flex items-center p-5 bg-slate-50 rounded-2xl border border-slate-100 group hover:border-emerald-200 hover:bg-emerald-50/30 transition-all">
                                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <span class="font-bold text-slate-700 group-hover:text-emerald-700">{{ $c->label }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-slate-900 rounded-[2rem] p-8 text-white shadow-2xl relative overflow-hidden">
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-500 opacity-10 rounded-full"></div>

                        <h3 class="text-xs font-black uppercase tracking-[0.2em] text-indigo-400 mb-8 relative z-10">Détails logistiques</h3>

                        <div class="space-y-8 relative z-10">
                            <div class="flex items-center gap-5">
                                <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-2xl">🏫</div>
                                <div>
                                    <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Classe</p>
                                    <p class="text-lg font-bold text-white">{{ $brief->classe->name }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-5">
                                <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-2xl">🏁</div>
                                <div>
                                    <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Sprint</p>
                                    <p class="text-lg font-bold text-white">{{ $brief->sprint->name }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-5">
                                <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-2xl">📅</div>
                                <div>
                                    <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">Configuration</p>
                                    <p class="text-lg font-bold text-white capitalize">{{ $brief->type }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-amber-50 border border-amber-200 rounded-3xl p-6 shadow-sm">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 bg-amber-200 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-amber-700 font-black">!</span>
                            </div>
                            <div>
                                <h4 class="font-black text-amber-900 text-sm uppercase mb-1">Important</h4>
                                <p class="text-xs text-amber-800 leading-relaxed font-medium">
                                    Assurez-vous d'avoir validé toutes les compétences listées avant de soumettre votre livrable final.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>
