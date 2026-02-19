{{--
<div class="container">
    <h2>Liste des Débriefings</h2>

    <a href="{{ route('debb.create') }}" class="btn btn-success mb-3">
        Nouveau débriefing
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Brief</th>
                <th>Apprenant</th>
                <th>Formateur</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($evaluations as $evaluation)
            <tr>
                <td>{{ $evaluation->brief->titre ?? '-' }}</td>
                <td>{{ $evaluation->apprenant->name ?? '-' }}</td>
                <td>{{ $evaluation->teacher->name ?? '-' }}</td>
                <td>{{ $evaluation->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('debb.show',$evaluation->id) }}" class="btn btn-info btn-sm">Voir</a>
                    <a href="{{ route('debb.edit',$evaluation->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('debb.destroy',$evaluation->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
 --}}
<<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Panel - Liste des Débriefings</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased">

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

                    <a href="{{ route('debb.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 bg-indigo-800 text-white font-semibold shadow-inner">
                        <span class="mr-3">💬</span>
                        Débriefings
                    </a>

                    <a href="{{ route('classeF') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                        <span class="mr-3 text-indigo-400 group-hover:text-white">🏫</span>
                        Classes
                    </a>
                </nav>
            </div>
        </aside>

        <main class="flex-1 p-10">

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Liste des Débriefings</h1>
                    <p class="text-gray-500 mt-1">Consultez et gérez les évaluations de vos apprenants.</p>
                </div>

                <a href="{{ route('debb.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-1 active:scale-95">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Nouveau débriefing
                </a>
            </div>

            <div class="bg-white shadow-xl rounded-2xl border border-gray-100 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Brief</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Apprenant</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Formateur</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-widest">Date</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-widest">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white text-gray-700">
                    @foreach($evaluations as $evaluation)
                        <tr class="hover:bg-indigo-50/40 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-bold text-indigo-700">{{ $evaluation->brief->titre ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-9 w-9 rounded-full bg-indigo-100 flex items-center justify-center mr-3 text-xs font-extrabold text-indigo-600 border border-indigo-200 shadow-sm">
                                        {{ strtoupper(substr($evaluation->apprenant->name ?? '?', 0, 1)) }}
                                    </div>
                                    <span class="font-medium">{{ $evaluation->apprenant->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-500 italic">{{ $evaluation->teacher->name ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-semibold border border-gray-200 shadow-sm">
                                    {{ $evaluation->created_at->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-1">
                                <a href="{{ route('debb.show',$evaluation->id) }}" class="inline-block px-3 py-1.5 bg-sky-50 text-sky-600 rounded-lg hover:bg-sky-600 hover:text-white transition-all duration-200">
                                    Voir
                                </a>

                                <a href="{{ route('debb.edit',$evaluation->id) }}" class="inline-block px-3 py-1.5 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-600 hover:text-white transition-all duration-200">
                                    Modifier
                                </a>

                                <form action="{{ route('debb.destroy',$evaluation->id) }}" method="POST" class="inline" onsubmit="return confirm('Confirmer la suppression ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1.5 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-600 hover:text-white transition-all duration-200">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{-- {{ $evaluations->links() }} --}}
            </div>
        </main>
    </div>

</body>
</html>
