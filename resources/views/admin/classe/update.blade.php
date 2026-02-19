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

<div class="flex-1 p-10">

    <div class="max-w-5xl mx-auto">

        {{-- HEADER --}}
        <div class="mb-10 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800">
                    Classe : <span class="text-indigo-600">{{ $classe->name }}</span>
                </h1>
                <p class="text-slate-400 text-sm mt-2 font-medium">
                    Liste officielle des apprenants inscrits
                </p>
            </div>

            <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-slate-200">
                <span class="text-slate-400 text-sm">Total</span>
                <span class="ml-2 text-xl font-bold text-indigo-600">
                    {{ count($classe->apprenants) }}
                </span>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b">
                        <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            Apprenant
                        </th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            Email professionnel
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($classe->apprenants as $e)

                    <tr class="hover:bg-indigo-50/40 transition">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-4">

                                <div class="h-11 w-11 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold shadow">
                                    {{ strtoupper(substr($e->name,0,1)) }}
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-700">
                                        {{ $e->name }}
                                    </p>
                                </div>

                            </div>
                        </td>

                        <td class="px-8 py-5 text-slate-500 font-medium">
                            {{ $e->email }}
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="2" class="text-center py-16">
                            <div class="text-5xl mb-3">📭</div>
                            <p class="text-slate-400 font-medium">
                                Aucun apprenant dans cette classe
                            </p>
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>
