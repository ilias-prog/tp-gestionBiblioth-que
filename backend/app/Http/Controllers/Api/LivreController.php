<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    // Consulter tous les livres
    public function index()
    {
        // Traitement à ajouter dans l'exercice 3
    }

    // Consulter un livre par ID
    public function show($id)
    {
        // Traitement à ajouter dans l'exercice 3
    }

    // Ajouter un nouveau livre
    public function store(Request $request)
    {
        // Traitement à ajouter dans l'exercice 3
    }

    // Modifier un livre
    public function update(Request $request, $id)
    {
        // Traitement à ajouter dans l'exercice 4
    }

    // Supprimer un livre
    public function destroy($id)
    {
        // Traitement à ajouter dans l'exercice 4
    }
}
