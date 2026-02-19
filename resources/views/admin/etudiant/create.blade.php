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



    <div class="max-w-2xl mx-auto my-12">
    <div class="bg-white border-2 border-slate-800 shadow-[8px_8px_0px_0px_rgba(30,41,59,1)] rounded-xl overflow-hidden">

        <div class="bg-slate-800 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex gap-1.5">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                    <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                </div>
                <span class="text-slate-300 font-mono text-xs uppercase tracking-widest ml-4">System_Import_v2.0</span>
            </div>
            <span class="text-white text-xs font-bold bg-slate-700 px-2 py-1 rounded">XLSX_ONLY</span>
        </div>

        <div class="p-8">
            <div class="mb-8">
                <h2 class="text-2xl font-black text-slate-900 uppercase">Importation Massive</h2>
                <p class="text-slate-500 font-medium">Traitement de la base de données étudiants via fichier structuré.</p>
            </div>

            <form action="{{ route('etudiants.import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="bg-slate-50 border-2 border-slate-200 rounded-xl p-6 border-dashed group hover:border-slate-800 transition-colors">
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <div class="bg-slate-800 p-4 rounded-lg text-white shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 014-4h4m-4 4l-4-4m4 4l4-4m-5 8h12a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>

                        <div class="flex-1 w-full">
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-wider mb-2">Fichier Source (Excel)</label>
                            <input type="file" name="file" required
                                class="w-full text-sm text-slate-600 font-mono
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-md file:border-2 file:border-slate-800
                                file:text-xs file:font-black file:uppercase
                                file:bg-white file:text-slate-800
                                hover:file:bg-slate-800 hover:file:text-white
                                cursor-pointer">
                        </div>
                    </div>
                </div>

                <div class="bg-amber-50 border-l-4 border-amber-400 p-4">
                    <div class="flex gap-3">
                        <span class="text-amber-600 text-lg font-bold">!</span>
                        <p class="text-xs text-amber-800 leading-relaxed font-medium">
                            <span class="font-bold">ATTENTION :</span> L'importation écrasera les doublons basés sur l'adresse email. Vérifiez l'ordre des colonnes avant de confirmer.
                        </p>
                    </div>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black uppercase tracking-tighter py-5 rounded-xl border-b-4 border-indigo-900 active:border-b-0 active:translate-y-1 shadow-lg transition-all flex items-center justify-center gap-3">
                    <span class="text-xl">⚡</span>
                    Exécuter l'importation de données
                </button>
            </form>

            <div class="mt-8 flex justify-between items-center text-[10px] font-bold text-slate-400 uppercase tracking-widest border-t border-slate-100 pt-6">
                <span>Statut : Prêt</span>
                <a href="#" class="hover:text-indigo-600 flex items-center gap-1">
                    <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"></path></svg>
                    Télécharger template.csv
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
