<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sprints</title>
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
                <a href="{{ route('sprint.index') }}" class="block py-3 px-4 rounded-xl bg-indigo-800 font-bold">Sprints</a>
                <a href="{{ route('competences.index') }}" class="block py-3 px-4 rounded-xl hover:bg-indigo-800">Compétences</a>
            </nav>
        </div>
    </aside>

    {{-- CONTENU --}}
    <main class="flex-1 max-w-6xl mx-auto my-10 px-4 w-full">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Sprints</h1>
                <p class="text-slate-500">Planification des étapes pédagogiques</p>
            </div>
            <a href="{{ route('sprint.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold transition shadow-lg shadow-indigo-100">
                + Nouveau
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xs font-black uppercase tracking-widest">
                        <th class="px-6 py-4">Ordre</th>
                        <th class="px-6 py-4">Nom du Sprint</th>
                        <th class="px-6 py-4">Classe</th>
                        <th class="px-6 py-4">Durée</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($sprints as $sprint)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-5">
                            <span class="w-8 h-8 flex items-center justify-center bg-indigo-50 text-indigo-600 rounded-lg font-bold text-sm">
                                {{ $sprint->ordre }}
                            </span>
                        </td>
                        <td class="px-6 py-5 font-bold text-slate-700">{{ $sprint->name }}</td>
                        <td class="px-6 py-5">
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-black uppercase tracking-tighter border border-slate-200">
                                {{ $sprint->classe->name }}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-slate-500 text-sm italic">
                            {{ $sprint->duration ?? '0' }} jours
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('sprint.edit', $sprint->id) }}" class="p-2 hover:bg-amber-50 rounded-lg text-slate-400 hover:text-amber-500 transition">
                                    ✏️
                                </a>
                                <form action="{{ route('sprint.destroy', $sprint->id) }}" method="POST" onsubmit="return confirm('Supprimer ce sprint ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-2 hover:bg-red-50 rounded-lg text-slate-400 hover:text-red-600 transition">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">
                            Aucun sprint trouvé pour cette sélection.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
