<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-100 to-slate-200 font-sans">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-72 bg-gradient-to-b from-indigo-950 to-indigo-900 text-indigo-100 shadow-2xl">
        <div class="p-8">
            <h2 class="text-3xl font-extrabold text-white mb-12 tracking-wide">
                Admin<span class="text-indigo-400">Panel</span>
            </h2>

            <nav class="space-y-3 text-sm font-semibold">
                <a href="#" class="block py-3 px-5 rounded-xl hover:bg-indigo-800/70 transition">Dashboard</a>
                <a href="{{ route('classe.index') }}" class="block py-3 px-5 rounded-xl hover:bg-indigo-800/70 transition">Classes</a>
                <a href="{{ route('sprint.index') }}" class="block py-3 px-5 rounded-xl hover:bg-indigo-800/70 transition">Sprints</a>
                <a href="{{ route('competences.index') }}" class="block py-3 px-5 rounded-xl bg-indigo-800 shadow-inner">Compétences</a>
            </nav>
        </div>
    </aside>

    {{-- CONTENT --}}
    <div class="flex-1 p-12">

        <div class="max-w-3xl mx-auto">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">

                {{-- HEADER --}}
                <div class="bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 px-10 py-10">
                    <h2 class="text-3xl font-bold text-white flex items-center">
                        <span class="mr-4 text-4xl">🎯</span>
                        Nouvelle Compétence
                    </h2>
                    <p class="text-emerald-50 mt-3 text-sm opacity-90">
                        Ajoutez une compétence au référentiel pour l'utiliser dans vos briefs.
                    </p>
                </div>

                {{-- FORM --}}
                <form action="{{ route('competences.store') }}" method="POST" class="p-10 space-y-8">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                        <div class="md:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-2 tracking-wider">Code</label>
                            <input type="text" name="code" placeholder="Ex: C1" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition font-mono font-bold text-emerald-600 shadow-sm">
                        </div>

                        <div class="md:col-span-3">
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-2 tracking-wider">Intitulé</label>
                            <input type="text" name="label" placeholder="Ex: Maquetter une application" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition shadow-sm">
                        </div>
                    </div>

                    <div class="pt-8 flex justify-end gap-5 border-t border-slate-100">
                        <a href="{{ route('competences.index') }}" class="px-6 py-3 text-slate-500 font-semibold hover:text-slate-800 transition">
                            Annuler
                        </a>
                        <button type="submit"
                            class="px-10 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl font-bold shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition">
                            Enregistrer
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
</body>

</html>
