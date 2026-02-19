{{-- <form action="{{ route('debb.store') }}" method="POST">
    @csrf

    <!-- Apprenant -->
    <div>
        <label>Apprenant :</label>
        <select name="apprenant_id" required>
            <option value="">-- Choisir --</option>
            @foreach($apprenants as $apprenant)
                <option value="{{ $apprenant->id }}">{{ $apprenant->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Brief -->
    <div>
        <label>Brief :</label>
        <select name="brief_id" id="brief-select" required>
            <option value="">-- Choisir --</option>
            @foreach($briefs as $brief)
                <option value="{{ $brief->id }}" data-competences='@json($brief->competences)'>
                    {{ $brief->title }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Competences -->
    <div id="competences-container">
        <!-- Competences du premier brief (optionnel) -->
    </div>

    <!-- Commentaire -->
    <div>
        <label>Commentaire :</label>
        <textarea name="comment"></textarea>
    </div>

    <button type="submit">Enregistrer</button>
</form>

<!-- JS pour afficher competences du brief sélectionné -->
<script>
const briefSelect = document.getElementById('brief-select');
const container = document.getElementById('competences-container');

function renderCompetences(competences) {
    container.innerHTML = '';
    if(!competences) return;

    competences.forEach(c => {
        container.innerHTML += `
            <div class="mb-2">
                <label>${c.label}</label>
                <select name="competences[${c.id}]" required>
                    <option value="">Non évalué</option>
                    <option value="1">Faible</option>
                    <option value="2">Moyen</option>
                    <option value="3">Bien</option>
                    <option value="4">Excellent</option>
                </select>
            </div>
        `;
    });
}

// Quand on change le brief
briefSelect.addEventListener('change', function() {
    const selected = this.selectedOptions[0];
    const competences = selected ? JSON.parse(selected.dataset.competences) : [];
    renderCompetences(competences);
});

// Si tu veux, on peut précharger les competences du premier brief
const firstBrief = briefSelect.selectedOptions[0];
if(firstBrief) renderCompetences(JSON.parse(firstBrief.dataset.competences));
</script> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Panel - Nouveau Débriefing</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased">

    <div class="flex min-h-screen">
        <aside class="w-72 bg-indigo-900 text-indigo-100 flex-shrink-0 shadow-xl min-h-screen">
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

        <main class="flex-1 p-10 overflow-y-auto">

            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Nouveau Débriefing</h1>
                <p class="text-gray-500">Évaluez les compétences de l'apprenant pour ce brief.</p>
            </div>

            <div class="max-w-4xl bg-white shadow-xl rounded-2xl border border-gray-100 p-8">
                <form action="{{ route('debb.store') }}" method="POST" class="space-y-8">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Apprenant</label>
                            <select name="apprenant_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 text-gray-900 rounded-xl focus:ring-2 focus:ring-indigo-500 transition outline-none">
                                <option value="">-- Sélectionner l'élève --</option>
                                @foreach($apprenants as $apprenant)
                                    <option value="{{ $apprenant->id }}">{{ $apprenant->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Brief de référence</label>
                            <select name="brief_id" id="brief-select" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 text-gray-900 rounded-xl focus:ring-2 focus:ring-indigo-500 transition outline-none">
                                <option value="">-- Sélectionner le projet --</option>
                                @foreach($briefs as $brief)
                                    <option value="{{ $brief->id }}" data-competences='@json($brief->competences)'>
                                        {{ $brief->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div id="competences-container" class="bg-indigo-50/30 rounded-2xl p-6 border border-indigo-100 min-h-[100px] transition-all">
                        <div class="flex flex-col items-center justify-center text-indigo-400 py-4">
                            <span class="text-3xl mb-2">📋</span>
                            <p class="text-sm italic">Veuillez choisir un brief pour charger les compétences à évaluer.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Commentaire global</label>
                        <textarea name="comment" rows="4" placeholder="Points forts, axes d'amélioration..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 text-gray-900 rounded-xl focus:ring-2 focus:ring-indigo-500 transition outline-none"></textarea>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-100">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-10 rounded-xl shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-1 active:scale-95">
                            Enregistrer l'évaluation
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
    const briefSelect = document.getElementById('brief-select');
    const container = document.getElementById('competences-container');

    function renderCompetences(competences) {
        if(!competences || competences.length === 0) {
            container.innerHTML = '<p class="text-center text-gray-400 py-4 italic">Aucune compétence trouvée pour ce brief.</p>';
            return;
        }

        container.innerHTML = '<h3 class="text-indigo-900 font-bold mb-4 flex items-center"><span class="mr-2">⚡</span> Compétences à évaluer</h3>';

        const grid = document.createElement('div');
        grid.className = 'grid gap-4';

        competences.forEach(c => {
            grid.innerHTML += `
                <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-white rounded-xl border border-indigo-100 shadow-sm hover:shadow-md transition">
                    <span class="font-semibold text-gray-700 mb-2 sm:mb-0">${c.label}</span>
                    <select name="competences[${c.id}]" required class="bg-indigo-50 border-none text-indigo-900 text-sm font-bold rounded-lg focus:ring-2 focus:ring-indigo-500 p-2 outline-none">
                        <option value="">Note...</option>
                        <option value="1">🔴 Faible</option>
                        <option value="2">🟠 Moyen</option>
                        <option value="3">🟢 Bien</option>
                        <option value="4">✨ Excellent</option>
                    </select>
                </div>
            `;
        });
        container.appendChild(grid);
    }

    briefSelect.addEventListener('change', function() {
        const selected = this.selectedOptions[0];
        const competences = selected && selected.dataset.competences ? JSON.parse(selected.dataset.competences) : [];
        renderCompetences(competences);
    });

    if(briefSelect.value) {
        const selected = briefSelect.selectedOptions[0];
        renderCompetences(JSON.parse(selected.dataset.competences));
    }
    </script>
</body>
</html>
