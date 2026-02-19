<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
     <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<div class="flex min-h-screen bg-slate-50 font-sans antialiased">

    <aside class="w-72 bg-indigo-900 text-indigo-100 flex-shrink-0 shadow-xl">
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
                    <span class="mr-3 text-indigo-400 group-hover:text-white">📊</span>
                    Dashboard
                </a>

                <a href="{{ route('briefs.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                    <span class="mr-3 text-indigo-400 group-hover:text-white">📝</span>
                    Briefs
                </a>

                <a href="{{ route('livrables.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                    <span class="mr-3 text-indigo-400 group-hover:text-white">📤</span>
                    Livrables
                </a>

                <a href="{{ route('debb.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                    <span class="mr-3 text-indigo-400 group-hover:text-white">💬</span>
                    Débriefings
                </a>

                <a href="{{ route('classeF') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                        <span class="mr-3 text-indigo-400 group-hover:text-white">🏫</span>
                        Classes
                </a>
            </nav>
        </div>
    </aside>


    <main class="flex-1 overflow-y-auto">

        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-10 p-6">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Dashboard Formateur</h1>
                    <p class="text-sm text-slate-500">Gérez vos projets et suivez vos étudiants</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <span class="block text-sm font-medium text-slate-700">Bonjour, Formateur</span>
                        <span class="text-xs text-green-500 flex items-center justify-end">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span> En ligne
                        </span>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-8 max-w-7xl mx-auto">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">

                <div class="bg-white border-l-4 border-indigo-500 shadow-sm hover:shadow-md transition-shadow rounded-xl p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Briefs actifs</p>
                            <h2 class="text-4xl font-black text-slate-800 mt-2">
                                {{ $briefsCount ?? 0 }}
                            </h2>
                        </div>
                        <div class="p-2 bg-indigo-50 rounded-lg text-indigo-600">🚀</div>
                    </div>
                </div>

                <div class="bg-white border-l-4 border-emerald-500 shadow-sm hover:shadow-md transition-shadow rounded-xl p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Livrables</p>
                            <h2 class="text-4xl font-black text-slate-800 mt-2">
                                {{ $livrablesCount ?? 0 }}
                            </h2>
                        </div>
                        <div class="p-2 bg-emerald-50 rounded-lg text-emerald-600">📁</div>
                    </div>
                </div>

                <div class="bg-white border-l-4 border-blue-500 shadow-sm hover:shadow-md transition-shadow rounded-xl p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Débriefings</p>
                            <h2 class="text-4xl font-black text-slate-800 mt-2">
                                {{ $debriefingsCount ?? 0 }}
                            </h2>
                        </div>
                        <div class="p-2 bg-blue-50 rounded-lg text-blue-600">🎤</div>
                    </div>
                </div>

            </div>

            <div class="bg-white shadow-sm border border-slate-200 rounded-2xl overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-slate-800">Dernières soumissions</h2>
                    <button class="text-indigo-600 hover:text-indigo-700 text-sm font-semibold">Voir tout →</button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="px-6 py-4">Étudiant</th>
                                <th class="px-6 py-4">Brief</th>
                                <th class="px-6 py-4">Date de dépôt</th>
                                <th class="px-6 py-4">Statut</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($livrables ?? [] as $livrable)
                            <tr class="hover:bg-indigo-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs mr-3">
                                            {{ substr($livrable->user->name, 0, 1) }}
                                        </div>
                                        <span class="font-medium text-slate-700">{{ $livrable->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $livrable->brief->title }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $livrable->created_at->format('d M, Y') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Reçu</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <span class="text-4xl mb-2">☁️</span>
                                        <p class="text-slate-400 font-medium">Aucun livrable disponible pour le moment.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
