<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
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

    {{-- MAIN CONTENT --}}
    <main class="flex-1 p-10">

        <div class="max-w-4xl mx-auto">
            <div class="bg-white border border-slate-200 shadow-xl rounded-3xl overflow-hidden">

                {{-- HEADER --}}
                <div class="bg-slate-900 p-8 text-white flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-black uppercase tracking-tighter italic">
                            Initialisation Classe
                        </h1>
                        <p class="text-slate-400 text-sm font-bold tracking-widest mt-1">
                            SYSTÈME DE GESTION ACADÉMIQUE v2.6
                        </p>
                    </div>

                    <div class="hidden sm:flex h-16 w-16 bg-indigo-600 rounded-2xl items-center justify-center text-3xl shadow-inner">
                        🏫
                    </div>
                </div>

                {{-- FORM --}}
                <form action="{{ route('classe.store') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-10">
                    @csrf

                    {{-- SECTION 1 --}}
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="bg-indigo-600 text-white text-xs font-black px-2 py-1 rounded">01</span>
                            <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight">
                                Identité de la Cohorte
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                            <div class="space-y-2">
                                <label class="text-xs font-black text-slate-500 uppercase tracking-widest">
                                    Nom de la Classe
                                </label>
                                <input type="text" name="name" required
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:border-indigo-600 focus:bg-white outline-none transition-all font-bold text-slate-800">
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-black text-slate-500 uppercase tracking-widest">
                                    Formateur Responsable
                                </label>

                                <div class="relative">
                                    <select name="teacher_id" required
                                        class="w-full appearance-none px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:border-indigo-600 focus:bg-white outline-none transition-all font-bold text-slate-700 cursor-pointer">
                                        <option value="" disabled selected>Attribuer un formateur...</option>
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}">👨‍🏫 {{ $teacher->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">▼</div>
                                </div>
                            </div>

                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-500 uppercase tracking-widest">
                                Objectifs & Notes
                            </label>
                            <textarea name="description" rows="3"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:border-indigo-600 focus:bg-white outline-none transition-all font-medium"></textarea>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    {{-- SECTION 2 --}}
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="bg-emerald-600 text-white text-xs font-black px-2 py-1 rounded">02</span>
                            <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight">
                                Base de Données Étudiants
                            </h3>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 border-dashed rounded-3xl p-8 flex flex-col md:flex-row items-center gap-6 hover:border-indigo-400 transition">

                            <div class="p-5 bg-white border border-slate-200 rounded-2xl shadow-sm text-3xl">
                                📁
                            </div>

                            <div class="flex-1 text-center md:text-left">
                                <h4 class="font-black text-slate-800 uppercase text-sm tracking-wide">
                                    Fichier Excel / CSV
                                </h4>
                                <p class="text-slate-500 text-xs font-medium mt-1">
                                    L'importation des élèves est obligatoire pour valider la création.
                                </p>

                                <input type="file" name="file" required
                                    class="mt-4 block w-full text-xs text-slate-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-xs file:font-black file:uppercase
                                    file:bg-slate-800 file:text-white
                                    hover:file:bg-indigo-600 transition-all cursor-pointer">
                            </div>
                        </div>
                    </div>

                    {{-- BUTTON --}}
                    <div class="pt-6">
                        <button type="submit"
                            class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black uppercase tracking-[0.2em] shadow-lg hover:bg-indigo-600 hover:-translate-y-1 active:scale-95 transition-all">
                            Finaliser & Déployer la Classe
                        </button>

                        <p class="text-center mt-6 text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                            ⚠️ Cette action créera les comptes étudiants et enverra les notifications système.
                        </p>
                    </div>

                </form>
            </div>
        </div>

    </main>
</div>
</body>
