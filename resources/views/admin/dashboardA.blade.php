<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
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

    {{-- MAIN --}}
    <main class="flex-1 p-10">

        {{-- HEADER --}}
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-slate-800">Dashboard Admin</h1>
            <p class="text-slate-500">Gestion globale de la plateforme</p>
        </div>

        {{-- CARDS --}}
        <div class="grid md:grid-cols-3 gap-8">

            {{-- COMPETENCES --}}
            <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-indigo-500">
                <p class="text-slate-500 text-sm uppercase">Compétences</p>
                <h2 class="text-4xl font-black mt-2 text-slate-800">
                    {{ $competencesCount }}
                </h2>
            </div>

            {{-- SPRINTS --}}
            <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-emerald-500">
                <p class="text-slate-500 text-sm uppercase">Sprints</p>
                <h2 class="text-4xl font-black mt-2 text-slate-800">
                    {{ $sprintsCount }}
                </h2>
            </div>

            {{-- CLASSES --}}
            <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-blue-500">
                <p class="text-slate-500 text-sm uppercase">Classes</p>
                <h2 class="text-4xl font-black mt-2 text-slate-800">
                    {{ $classesCount }}
                </h2>
            </div>

        </div>

    </main>

</div>

</body>
</html>
