<?php

namespace App\Http\Controllers;

use App\Models\Membres;
use App\Http\Requests\StoreMembresRequest;
use App\Http\Requests\UpdateMembresRequest;
use App\Models\Utilisateurs;
use Illuminate\Support\Facades\Hash;
use App\Models\Tontines;
class MembresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMembresRequest $request)
    {

        $user = Utilisateurs::where('telephone', $request->telephone)
                    ->orWhere('email', $request->email)
                    ->first();

        // User n'existe pas → on le crée
        if (!$user) {
            $user = Utilisateurs::create([
                'nom' => $request->nom,
                'telephone' => $request->telephone,
                'email' => $request->email,
                'password' => Hash::make('default1234'), // temporaire
            ]);

            $membre = Membres::create([
            'id_tontine' => $request->id_tontine,
            'id_utilisateur' => $user->id,
            'role' => $request->role,
            'position' => $request->position,
            'date_adhesion' => $request->date_adhesion,
            ]);

        }else{

            $existe = Membres::where([
                'id_tontine' => $request->id_tontine,
                'id_utilisateur' => $user->id
            ])->exists();


            if ($existe) {
                return response()->json([
                    'message' => 'Cet utilisateur est déjà membre de cette tontine'
                ], 409); // 409 Conflict
            }
                $membre = Membres::create([
                'id_tontine' => $request->id_tontine,
                'id_utilisateur' => $user->id,
                'role' => $request->role,
                'position' => $request->position,
                'date_adhesion' => $request->date_adhesion,
                ]);
        }



        return response()->json([
                'message' => 'Membre ajouté avec succès à la tontine',
                'id_utilisateur' => $user->id,
                'nom' => $user->nom,
        ], 201);

    }

    //je recupere les membre de la  tontine passer en parametre
    public function getMembreParTontine($id_tontine){

        $membre = Tontines::with(['membres' => function($query) {
                $query->select('id', 'id_tontine', 'id_utilisateur','role','position','statut_paiement' ) // champs de la table membres
                    ->with(['utilisateur' => function($q) {
                        $q->select('id', 'nom', 'telephone'); // champs de la table utilisateurs
                    }]);
            }])->select('id','nom')->where('id', $id_tontine)->get();

        return response()->json($membre,200);

    }

    /**
     * Display the specified resource.
     */
    public function show(Membres $membres)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Membres $membres)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMembresRequest $request, Membres $membres)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Membres $membres)
    {
        //
    }
}
