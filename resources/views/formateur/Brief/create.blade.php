<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeacherPanel - Créer un Brief</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                <a href="{{ route('classe.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                    <span class="mr-3 text-indigo-400 group-hover:text-white">🏫</span> Classes
                </a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 p-10 bg-slate-50">
        <div class="max-w-4xl mx-auto">

            <div class="mb-6">
                <a href="{{ route('briefs.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 flex items-center transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Retour à la liste
                </a>
            </div>

            <div class="bg-white shadow-xl rounded-2xl border border-slate-200 overflow-hidden">
                <div class="bg-slate-900 px-8 py-8">
                    <h2 class="text-2xl font-bold text-white tracking-tight">Créer un nouveau Brief</h2>
                    <p class="text-slate-400 text-sm mt-1">Remplissez les informations pour lancer un nouveau projet pédagogique.</p>
                </div>

                <form method="POST" action="{{ route('briefs.store') }}" class="p-8 space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Titre du Brief</label>
                        <input type="text" name="title" placeholder="Ex: Développement d'une API REST" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-400">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Description</label>
                        <textarea name="description" rows="4" placeholder="Objectifs et consignes du brief..."
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-400"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Durée (jours)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-3.5 text-slate-400 text-lg">🕒</span>
                                <input type="number" name="duration" placeholder="Ex: 5" required
                                    class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Type de projet</label>
                            <select name="type" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all cursor-pointer">
                                <option value="individual">👤 Individuel</option>
                                <option value="group" selected>👥 Collectif</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-100 pt-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Sprint</label>
                            <select name="sprint_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all cursor-pointer">
                                <option value="" disabled selected>Sélectionner un sprint</option>
                                @foreach($sprints as $sprint)
                                    <option value="{{ $sprint->id }}">{{ $sprint->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Classe</label>
                            <select name="classe_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all cursor-pointer">
                                <option value="" disabled selected>Attribuer à une classe</option>
                                @foreach($classes as $classe)
                                    <option value="{{ $classe->id }}">{{ $classe->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-indigo-700 mb-2 uppercase tracking-wide">Compétences visées</label>
                        <select name="competences[]" multiple required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all min-h-[150px] shadow-inner appearance-none">
                            @foreach($competences as $competence)
                                <option value="{{ $competence->id }}" class="py-3 px-4 border-b border-slate-200/50 last:border-0 hover:bg-indigo-50 transition-colors checked:bg-indigo-600 checked:text-white">
                                    {{ $competence->label }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-500 mt-2 flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"></path></svg>
                            Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs compétences.
                        </p>
                    </div>

                    <div class="pt-6 flex items-center justify-end gap-4 border-t border-slate-100">
                        <button type="reset" class="px-6 py-3 text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest">
                            Annuler
                        </button>
                        <button type="submit" class="px-10 py-4 bg-indigo-600 text-white rounded-xl font-extrabold shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all active:scale-95 uppercase tracking-wide">
                            🚀 Créer le Brief
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </main>
</div>

</body>
</html>
