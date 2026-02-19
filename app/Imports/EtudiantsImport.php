<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;

class EtudiantsImport implements ToModel
{
    public function model(array $row)
    {
        // ignorer header
        if ($row[0] == 'Nom') return null;

        return new User([
            'name' => $row[0],
            'email' => $row[1],
            'password' => Hash::make($row[2]),
            'role' => 'etudiant'
        ]);
    }
}
