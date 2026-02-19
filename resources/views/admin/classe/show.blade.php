<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste des Apprenants - {{ $classe->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans">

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

    {{-- CONTENT --}}
    <main class="flex-1 p-10">

        <div class="max-w-5xl mx-auto">

            {{-- HEADER --}}
            <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tight">
                        Classe :
                        <span class="text-indigo-600">{{ $classe->name }}</span>
                    </h1>
                    <p class="text-slate-500 mt-1 uppercase text-xs font-bold tracking-widest">
                        Liste officielle des apprenants
                    </p>
                </div>

                <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-slate-200">
                    <span class="text-slate-400 text-sm">Total :</span>
                    <span class="font-bold text-slate-800">
                        {{ count($classe->apprenants) }}
                    </span>
                </div>
            </div>

            {{-- TABLE CARD --}}
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-wider">
                                Apprenant
                            </th>
                            <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-wider">
                                Email Professionnel
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($classe->apprenants as $e)
                        <tr class="hover:bg-indigo-50/30 transition-colors group">

                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 text-white flex items-center justify-center font-bold text-sm shadow-sm mr-4">
                                        {{ strtoupper(substr($e->name, 0, 1)) }}
                                    </div>

                                    <span class="font-semibold text-slate-700 group-hover:text-indigo-700 transition-colors">
                                        {{ $e->name }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center text-slate-500">
                                    <span class="mr-2 text-indigo-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </span>
                                    <span class="text-sm font-medium">
                                        {{ $e->email }}
                                    </span>
                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if(count($classe->apprenants) == 0)
                <div class="p-12 text-center">
                    <div class="text-4xl mb-3">👻</div>
                    <p class="text-slate-400 font-medium">
                        Aucun apprenant n'est encore inscrit dans cette classe.
                    </p>
                </div>
                @endif

            </div>

        </div>

    </main>

</div>
</body>

</html>
