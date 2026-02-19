<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-72 bg-indigo-900 text-indigo-100 shadow-xl">
        <div class="p-8">
            <h2 class="text-2xl font-extrabold text-white mb-10">
                Admin<span class="text-indigo-400">Panel</span>
            </h2>

            <nav class="space-y-2">
                <a href="#" class="block py-3 px-4 rounded-xl hover:bg-indigo-800">Dashboard</a>
                <a href="{{ route('classe.index') }}" class="block py-3 px-4 rounded-xl hover:bg-indigo-800">Classes</a>
                <a href="{{ route('sprint.index') }}" class="block py-3 px-4 rounded-xl hover:bg-indigo-800">Sprints</a>
                <a href="{{ route('competences.index') }}" class="block py-3 px-4 rounded-xl hover:bg-indigo-800">Compétences</a>
            </nav>
        </div>
    </aside>

    {{-- CONTENU PRINCIPAL --}}
    <div class="flex-1 max-w-5xl mx-auto my-10 px-4">
        <div class="flex flex-col sm:flex-row items-center justify-between mb-8 gap-4">
            <h1 class="text-3xl font-extrabold text-slate-800">Référentiel Compétences</h1>
            <a href="{{ route('competences.create') }}" class="inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-emerald-200 transition-all">
                <span class="mr-2 text-xl">+</span> Ajouter une compétence
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-xs font-black uppercase tracking-widest">
                        <th class="px-8 py-6 w-24">Code</th>
                        <th class="px-8 py-6">Intitulé</th>
                        <th class="px-8 py-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($competences as $competence)
                    <tr class="hover:bg-indigo-50/30 transition-colors group">
                        <td class="px-8 py-5 font-mono font-bold text-emerald-600">{{ $competence->code }}</td>
                        <td class="px-8 py-5 text-slate-700 font-medium">{{ $competence->label }}</td>
                        <td class="px-8 py-5">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('competences.edit', $competence->id) }}" class="p-2 hover:bg-indigo-50 rounded-lg text-slate-400 hover:text-indigo-600 transition">
                                    ✏️
                                </a>
                                <form action="{{ route('competences.destroy', $competence->id) }}" method="POST" onsubmit="return confirm('Supprimer cette compétence ?')">
                                    @csrf @method('DELETE')
                                    <button class="p-2 hover:bg-red-50 rounded-lg text-slate-400 hover:text-red-600 transition">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-8 py-16 text-center text-slate-400 italic">
                            Aucune compétence enregistrée.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
