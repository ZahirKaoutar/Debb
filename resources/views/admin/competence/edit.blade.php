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
<div class="max-w-2xl mx-auto my-12">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="bg-indigo-900 px-8 py-8 text-white">
            <h2 class="text-2xl font-bold flex items-center">
                <span class="mr-3 text-3xl">✏️</span>
                Modifier la Compétence
            </h2>
            <p class="text-indigo-300 mt-2 text-sm uppercase font-mono tracking-widest">
                ID: #{{ $competence->id }} | Code actuel: {{ $competence->code }}
            </p>
        </div>

        <form action="{{ route('competences.update', $competence->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="md:col-span-1">
                    <label class="block text-sm font-bold text-slate-700 uppercase mb-2">Code</label>
                    <input type="text" name="code" value="{{ old('code', $competence->code) }}" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all font-mono font-bold">
                </div>

                <div class="md:col-span-3">
                    <label class="block text-sm font-bold text-slate-700 uppercase mb-2">Intitulé de la compétence</label>
                    <input type="text" name="label" value="{{ old('label', $competence->label) }}" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all">
                </div>
            </div>

            <div class="pt-6 flex justify-end gap-4 border-t border-slate-50">
                <a href="{{ route('competences.index') }}" class="px-6 py-3 text-slate-500 font-semibold hover:text-slate-700 transition-colors">
                    Retour
                </a>
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-1 transition-all">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
