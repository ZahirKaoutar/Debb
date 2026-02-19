{{-- <div class="container">
    <h2>Modifier Débriefing</h2>

    <form action="{{ route('debb.update', $evaluation->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Apprenant -->
        <div class="mb-3">
            <label>Apprenant :</label>
            <select name="apprenant_id" required>
                @foreach($apprenants as $apprenant)
                    <option value="{{ $apprenant->id }}" @selected($apprenant->id == $evaluation->apprenant_id)>
                        {{ $apprenant->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Brief -->
        <div class="mb-3">
            <label>Brief :</label>
            <select name="brief_id" id="brief-select" required>
                @foreach($briefs as $brief)
                    <option value="{{ $brief->id }}"
                        data-competences='@json($brief->competences)'
                        @selected($brief->id == $evaluation->brief_id)>
                        {{ $brief->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Competences -->
        <div id="competences-container">
            <!-- Competences seront générées par JS -->
        </div>

        <!-- Commentaire -->
        <div class="mb-3">
            <label>Commentaire :</label>
            <textarea name="comment">{{ $evaluation->comment }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Mettre à jour</button>
    </form>
</div>

<script>
const briefSelect = document.getElementById('brief-select');
const container = document.getElementById('competences-container');

// Competences déjà enregistrées pour l'évaluation
const savedCompetences = @json(
    $evaluation->competences->mapWithKeys(fn($ec) => [$ec->competence_id => $ec->niveau])
);

function renderCompetences(competences) {
    container.innerHTML = '';
    if (!competences) return;

    competences.forEach(c => {
        const niveau = savedCompetences[c.id] ?? '';
        container.innerHTML += `
            <div class="mb-2">
                <label>${c.label}</label>
                <select name="competences[${c.id}]" required>
                    <option value="">Non évalué</option>
                    <option value="1" ${niveau==1?'selected':''}>Faible</option>
                    <option value="2" ${niveau==2?'selected':''}>Moyen</option>
                    <option value="3" ${niveau==3?'selected':''}>Bien</option>
                    <option value="4" ${niveau==4?'selected':''}>Excellent</option>
                </select>
            </div>
        `;
    });
}

// Afficher competences du Brief sélectionné
briefSelect.addEventListener('change', function() {
    const selected = this.selectedOptions[0];
    const competences = selected ? JSON.parse(selected.dataset.competences) : [];
    renderCompetences(competences);
});

// Précharger competences du brief actuel
const initialBrief = briefSelect.selectedOptions[0];
if(initialBrief) renderCompetences(JSON.parse(initialBrief.dataset.competences));
</script> --}}



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeacherPanel - Modifier Débriefing</title>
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
                    <span class="mr-3 text-indigo-400 group-hover:text-white">📊</span> Dashboard
                </a>
                <a href="{{ route('briefs.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                    <span class="mr-3 text-indigo-400 group-hover:text-white">📝</span> Briefs
                </a>
                <a href="{{ route('livrables.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                    <span class="mr-3 text-indigo-400 group-hover:text-white">📤</span> Livrables
                </a>
                <a href="{{ route('debb.index') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 bg-indigo-800 text-white font-semibold">
                    <span class="mr-3">💬</span> Débriefings
                </a>
               <a href="{{ route('classeF') }}" class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 hover:bg-indigo-800 hover:text-white">
                        <span class="mr-3 text-indigo-400 group-hover:text-white">🏫</span>
                        Classes
                    </a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 p-10">
        <div class="max-w-4xl mx-auto">

            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">Modifier Débriefing</h2>
                <a href="{{ route('debb.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Annuler</a>
            </div>

            <form action="{{ route('debb.update', $evaluation->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Apprenant :</label>
                            <select name="apprenant_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition">
                                @foreach($apprenants as $apprenant)
                                    <option value="{{ $apprenant->id }}" @selected($apprenant->id == $evaluation->apprenant_id)>
                                        {{ $apprenant->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Brief :</label>
                            <select name="brief_id" id="brief-select" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition">
                                @foreach($briefs as $brief)
                                    <option value="{{ $brief->id }}"
                                        data-competences='@json($brief->competences)'
                                        @selected($brief->id == $evaluation->brief_id)>
                                        {{ $brief->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100">
                        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Évaluation des compétences</h3>
                        <div id="competences-container" class="grid gap-4">
                            </div>
                    </div>

                    <div class="space-y-2 pt-6 border-t border-gray-100">
                        <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Commentaire :</label>
                        <textarea name="comment" rows="4" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="Saisissez vos remarques ici...">{{ $evaluation->comment }}</textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full md:w-auto px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-100 transition transform hover:-translate-y-0.5">
                            Mettre à jour l'évaluation
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</div>

<script>
const briefSelect = document.getElementById('brief-select');
const container = document.getElementById('competences-container');

// Competences déjà enregistrées pour l'évaluation
const savedCompetences = @json(
    $evaluation->competences->mapWithKeys(fn($ec) => [$ec->competence_id => $ec->niveau])
);

function renderCompetences(competences) {
    container.innerHTML = '';
    if (!competences) return;

    competences.forEach(c => {
        const niveau = savedCompetences[c.id] ?? '';
        // Note: J'ai ajouté des classes Tailwind dans le template string pour que le JS génère du design
        container.innerHTML += `
            <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100 group hover:bg-white hover:shadow-sm transition">
                <label class="font-semibold text-gray-700 mb-2 sm:mb-0">${c.label}</label>
                <select name="competences[${c.id}]" required class="bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">Non évalué</option>
                    <option value="1" ${niveau==1?'selected':''}>🔴 Faible</option>
                    <option value="2" ${niveau==2?'selected':''}>🟠 Moyen</option>
                    <option value="3" ${niveau==3?'selected':''}>🟢 Bien</option>
                    <option value="4" ${niveau==4?'selected':''}>✨ Excellent</option>
                </select>
            </div>
        `;
    });
}

// Afficher competences du Brief sélectionné
briefSelect.addEventListener('change', function() {
    const selected = this.selectedOptions[0];
    const competences = selected ? JSON.parse(selected.dataset.competences) : [];
    renderCompetences(competences);
});

// Précharger competences du brief actuel
const initialBrief = briefSelect.selectedOptions[0];
if(initialBrief) renderCompetences(JSON.parse(initialBrief.dataset.competences));
</script>

</body>
</html>
