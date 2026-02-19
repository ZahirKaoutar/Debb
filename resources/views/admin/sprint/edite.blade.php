<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Sprint</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-72 bg-indigo-900 text-indigo-100 shadow-xl sticky top-0 h-screen">
        <div class="p-8 flex flex-col h-full">
            <h2 class="text-2xl font-extrabold text-white mb-10">
                Admin<span class="text-indigo-400">Panel</span>
            </h2>

            <nav class="space-y-2 flex-1 overflow-y-auto">
                <a href="#" class="block py-3 px-4 rounded-xl hover:bg-indigo-800">Dashboard</a>
                <a href="{{ route('classe.index') }}" class="block py-3 px-4 rounded-xl hover:bg-indigo-800">Classes</a>
                <a href="{{ route('sprint.index') }}" class="block py-3 px-4 rounded-xl hover:bg-indigo-800">Sprints</a>
                <a href="{{ route('competences.index') }}" class="block py-3 px-4 rounded-xl hover:bg-indigo-800">Compétences</a>
            </nav>
        </div>
    </aside>

    {{-- CONTENU --}}
    <main class="flex-1 max-w-2xl mx-auto my-12 px-4 w-full">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden">

            <div class="bg-indigo-600 px-8 py-10 rounded-t-3xl shadow-md text-white">
                <h2 class="text-2xl font-bold flex items-center">
                    <span class="mr-3">⚙️</span> Modifier le Sprint
                </h2>
                <p class="text-indigo-100 mt-2">Mise à jour de : <span class="font-bold underline">{{ $sprint->name }}</span></p>
            </div>

            <form action="{{ route('sprint.update', $sprint->id) }}" method="POST" class="p-10 space-y-8">
                @csrf
                @method('PUT')

                <div class="space-y-3">
                    <label class="block text-sm font-bold text-slate-700 uppercase tracking-wider">Classe rattachée</label>
                    <div class="relative group">
                        <select name="classes_id" class="w-full appearance-none bg-slate-50 border border-slate-200 px-5 py-4 rounded-2xl font-semibold text-slate-700 shadow-sm hover:shadow-md focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all cursor-pointer">
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ $sprint->classes_id == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 group-hover:text-indigo-500 transition-colors">
                            ▼
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="block text-sm font-bold text-slate-700 uppercase tracking-wider">Nom du Sprint</label>
                        <input type="text" name="name" value="{{ old('name', $sprint->name) }}"
                            class="w-full bg-slate-50 border border-slate-200 px-5 py-4 rounded-2xl font-semibold hover:shadow-md focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all">
                    </div>

                    <div class="space-y-3">
                        <label class="block text-sm font-bold text-slate-700 uppercase tracking-wider">Ordre</label>
                        <input type="number" name="ordre" value="{{ old('ordre', $sprint->ordre) }}"
                            class="w-full bg-slate-50 border border-slate-200 px-5 py-4 rounded-2xl font-mono font-bold text-indigo-600 hover:shadow-md focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all">
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-bold text-slate-700 uppercase tracking-wider">Durée (jours)</label>
                    <input type="number" name="duration"
                        value="{{ old('duration', $sprint->duration) }}"
                        class="w-full bg-slate-50 border border-slate-200 px-5 py-4 rounded-2xl font-semibold hover:shadow-md focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all">
                </div>

                <div class="pt-8 flex items-center justify-end gap-6 border-t border-slate-50">
                    <a href="{{ route('sprint.index') }}" class="text-slate-400 font-bold hover:text-slate-600 transition">Annuler</a>
                    <button type="submit" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-1 transition-all">
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </main>

</div>
</body>
</html>
