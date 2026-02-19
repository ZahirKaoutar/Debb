<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeacherPanel - Détail Débriefing</title>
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

                <a href="{{ route('debb.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 bg-indigo-800 text-white font-semibold">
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
        <div class="max-w-5xl mx-auto">

            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">Détail du Débriefing</h2>
                    <p class="text-gray-500 mt-1">Consultation des évaluations de l'apprenant.</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('debb.index') }}" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition shadow-sm font-medium">
                        Retour
                    </a>
                    <a href="{{ route('debb.edit', $evaluation->id) }}" class="px-4 py-2 bg-indigo-600 rounded-lg text-white hover:bg-indigo-700 transition shadow-md font-bold">
                        Modifier
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="md:col-span-1 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Informations</h3>
                    <div class="space-y-4">
                        <div class="border-b border-gray-50 pb-2">
                            <strong class="text-indigo-600 block text-xs uppercase tracking-wider mb-1">Brief</strong>
                            <span class="text-gray-900 font-bold leading-tight">{{ $evaluation->brief->title }}</span>
                        </div>
                        <div class="border-b border-gray-50 pb-2">
                            <strong class="text-indigo-600 block text-xs uppercase tracking-wider mb-1">Apprenant</strong>
                            <span class="text-gray-900 font-medium">{{ $evaluation->apprenant->name }}</span>
                        </div>
                        <div class="border-b border-gray-50 pb-2">
                            <strong class="text-indigo-600 block text-xs uppercase tracking-wider mb-1">Formateur</strong>
                            <span class="text-gray-700">{{ $evaluation->teacher->name }}</span>
                        </div>
                        <div class="mt-4">
                            <strong class="text-indigo-600 block text-xs uppercase tracking-wider mb-2">Commentaire</strong>
                            <div class="p-3 bg-indigo-50 rounded-lg text-gray-600 italic text-sm border-l-4 border-indigo-400 leading-relaxed">
                                {{ $evaluation->comment ?: 'Aucun commentaire n\'a été ajouté.' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden h-fit">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h4 class="font-bold text-gray-800 tracking-tight">Compétences évaluées</h4>
                        <span class="text-xs font-bold text-indigo-500 bg-indigo-50 px-2 py-1 rounded">
                            {{ $evaluation->competences->count() }} Compétences
                        </span>
                    </div>

                    <ul class="divide-y divide-gray-100">
                        @foreach($evaluation->competences as $evalCompetence)
                            <li class="px-6 py-5 flex items-center justify-between hover:bg-gray-50 transition-colors">
                                <span class="text-gray-700 font-semibold tracking-tight">
                                    {{ $evalCompetence->competence->label ?? '—' }}
                                </span>

                                <span class="px-4 py-1 rounded-full text-xs font-bold shadow-sm border
                                    @if($evalCompetence->niveau >= 3)
                                        bg-green-100 text-green-700 border-green-200
                                    @elseif($evalCompetence->niveau == 2)
                                        bg-orange-100 text-orange-700 border-orange-200
                                    @else
                                        bg-gray-100 text-gray-600 border-gray-200
                                    @endif">
                                    Niveau {{ $evalCompetence->niveau ?? 'Non évalué' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    @if($evaluation->competences->isEmpty())
                        <div class="p-10 text-center">
                            <p class="text-gray-400 italic">Aucune compétence n'a été rattachée à cette évaluation.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </main>
</div>

</body>
</html>
