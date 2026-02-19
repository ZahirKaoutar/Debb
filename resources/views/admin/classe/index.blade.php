<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
      <script src="https://cdn.tailwindcss.com"></script>
</head>
<<body class="bg-slate-50 font-sans">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-72 bg-indigo-900 text-indigo-100 shadow-xl flex-shrink-0">
        <div class="p-8">
            <h2 class="text-2xl font-extrabold text-white mb-10">
                Admin<span class="text-indigo-400">Panel</span>
            </h2>

            <nav class="space-y-2">
                <a href="#" class="block py-3 px-4 rounded-xl hover:bg-indigo-800 transition">Dashboard</a>
                <a href="{{ route('classe.index') }}" class="block py-3 px-4 rounded-xl hover:bg-indigo-800 transition">Classes</a>
                <a href="{{ route('sprint.index') }}" class="block py-3 px-4 rounded-xl hover:bg-indigo-800 transition">Sprints</a>
                <a href="{{ route('competences.index') }}" class="block py-3 px-4 rounded-xl hover:bg-indigo-800 transition">Compétences</a>
            </nav>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 p-10">

        <div class="max-w-7xl mx-auto">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
                <div>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tight">
                        Liste des Classes
                    </h1>
                    <p class="text-slate-500 mt-1">
                        Gérez vos cohortes et suivez l'évolution des apprenants.
                    </p>
                </div>

                <a href="{{ route('classe.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all">
                    <span class="mr-2">+</span> Nouvelle Classe
                </a>
            </div>

            {{-- GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($classes as $classe)
                    <div class="group bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl hover:border-indigo-300 transition-all duration-300 overflow-hidden">

                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-xl font-bold">
                                    {{ substr($classe->name, 0, 1) }}
                                </div>
                                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase rounded-full">
                                    Actif
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">
                                {{ $classe->name }}
                            </h3>

                            <p class="text-slate-500 text-sm mt-2 line-clamp-2">
                                {{ $classe->description ?? 'Aucune description disponible pour cette classe.' }}
                            </p>

                            <div class="flex items-center gap-4 mt-6 pt-6 border-t border-slate-50">
                                <div class="flex flex-col">
                                    <span class="text-lg font-bold text-slate-800">
                                        {{ count($classe->apprenants) }}
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">
                                        Apprenants
                                    </span>
                                </div>

                                <div class="w-px h-8 bg-slate-100"></div>

                                <div class="flex flex-col">
                                    <span class="text-lg font-bold text-slate-800">12</span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">
                                        Briefs
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 px-6 py-4 flex items-center justify-between">
                            <a href="{{ route('classe.show', $classe->id) }}"
                               class="text-sm font-bold text-slate-600 hover:text-indigo-600 transition">
                                Détails
                            </a>

                            <div class="flex gap-3">
                                <a href="{{ route('classe.edit', $classe->id) }}"
                                   class="p-2 text-slate-400 hover:text-amber-500 transition">
                                    ✏️
                                </a>

                                <form action="{{ route('classe.destroy', $classe->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer cette classe ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-2 text-slate-400 hover:text-red-500 transition">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                @empty

                    <div class="col-span-full py-20 bg-white rounded-3xl border-2 border-dashed border-slate-200 text-center">
                        <p class="text-slate-400 font-medium">
                            Aucune classe créée pour le moment.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>

    </main>

</div>
</body>
