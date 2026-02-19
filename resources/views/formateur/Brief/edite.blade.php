<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeacherPanel - Modifier le Brief</title>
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

            <div class="mb-6 flex justify-between items-center">
                <a href="{{ route('briefs.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 flex items-center transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Retour à la liste
                </a>
            </div>

            <div class="bg-white shadow-xl rounded-2xl border border-slate-200 overflow-hidden">
                <div class="bg-indigo-600 px-8 py-6">
                    <h2 class="text-2xl font-bold text-white">Modifier le Brief</h2>
                    <p class="text-indigo-100 text-sm opacity-80">Mise à jour des informations pour le projet : {{ $brief->title }}</p>
                </div>

                <form action="{{ route('briefs.update', $brief->id) }}" method="POST" class="p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Titre</label>
                        <input type="text" name="title" value="{{ old('title', $brief->title) }}"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Description</label>
                        <textarea name="description" rows="4"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all"
                            required>{{ old('description', $brief->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Durée (jours)</label>
                            <input type="number" name="duration" value="{{ old('duration', $brief->duration) }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Type</label>
                            <select name="type"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all cursor-pointer" required>
                                <option value="individuel" @selected(old('type', $brief->type)=='individuel')>👤 Individuel</option>
                                <option value="collectif" @selected(old('type', $brief->type)=='collectif')>👥 Collectif</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-50">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Sprint</label>
                            <select name="sprint_id"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all cursor-pointer" required>
                                @foreach($sprints as $sprint)
                                    <option value="{{ $sprint->id }}" @selected(old('sprint_id', $brief->sprint_id) == $sprint->id)>
                                        {{ $sprint->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Classe</label>
                            <select name="classe_id"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all cursor-pointer" required>
                                @foreach($classes as $classe)
                                    <option value="{{ $classe->id }}" @selected(old('classe_id', $brief->classe_id) == $classe->id)>
                                        {{ $classe->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-50">
                        <label class="block text-sm font-bold text-indigo-700 mb-4 uppercase tracking-wide">Compétences visées</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($competences as $competence)
                                <label class="flex items-center p-3 rounded-xl border border-gray-100 bg-gray-50 hover:bg-indigo-50 cursor-pointer transition-colors group">
                                    <input type="checkbox" name="competences[]" value="{{ $competence->id }}"
                                        @checked(in_array($competence->id, $brief->competences->pluck('id')->toArray()))
                                        class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 transition-all">
                                    <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-indigo-900 transition-colors">
                                        {{ $competence->label }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-6 flex items-center justify-end gap-4 border-t border-gray-100">
                        <button type="submit"
                            class="w-full md:w-auto px-10 py-4 bg-indigo-600 text-white rounded-xl font-extrabold shadow-lg shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-1 transition-all active:scale-95 uppercase tracking-wide">
                            💾 Mettre à jour le Brief
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

</body>
</html>
