<?php

namespace App\Http\Controllers;

use App\Models\Paiements;
use App\Http\Requests\StorePaiementsRequest;
use App\Http\Requests\UpdatePaiementsRequest;
use App\Models\Tontines;
use App\Models\Utilisateurs;
use App\Models\Membres;

class PaiementsController extends Controller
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
    public function store(StorePaiementsRequest $request)
    {
        //
        $paiement = new Paiements();
        if($request->mode_paiement=='cash'){
            $user= Utilisateurs::where(['telephone'=>$request->telephone])->exists();
            if(!$user){
                return response()->json([
                    'message' => "Utilisateur non trouvé avec ce numéro de téléphone"
                ], 404); // 404 Not Found
            }
            $user_is_tontine= Tontines::where(['id'=>$request->id_tontine,'id_utilisateur'=>$user->id])->exists();
            if(!$user_is_tontine){
                return response()->json([
                    'message' => "L'utilisateur n'est pas associé à cette tontine"
                ], 404); // 404 Not Found
            }

            $paiement->id_utilisateur = $user->id;
            $paiement->mode_paiement = 'cash';
            $paiement->id_tontine = $request->id_tontine;
            $paiement->montant = $request->montant;
            $paiement->periode = $request->periode??3;
            $paiement->date_vercement = now();
            $paiement->save();

            //je recupere le montant du a payer,la date de demarrage et la frequence de la tontine
            $infoTontine =Tontines::where('id',$request->id_tontine)->select('montant','frequence','date_demarrage');
            //je calcule le nombre de jour entre la date de demarrage et aujourd'hui
            $nombre_jours=$infoTontine->date_demarrage ->diffInDays(now());
            if($infoTontine->frequence == 'hebdomadaire'){
                $nombre_jours =floor($nombre_jours/7);
            }
            elseif($infoTontine->frequence == 'mensuel'){
                $nombre_jours =floor($nombre_jours/30);
            }
            $montant_du = $nombre_jours * $infoTontine->montant;
            $totalPayees = Paiements::where('id_utilisateur', $user->id)
            ->where('id_tontine', $request->id_tontine)
            ->sum('montant');
            if($totalPayees >= $montant_du){
                //mettre a jour le statut du membre  a jour
                $membre =Membres::where(['id_utilisateur'=>$user->id,'id_tontine'=>$request->id_tontine])->first();
                $membre->statut_paiement ='a_jour';
                $membre->save();
            }else{
                //mettre a jour le statut du membre en retard
                $membre =Membres::where(['id_utilisateur'=>$user->id,'id_tontine'=>$request->id_tontine])->first();
                $membre->statut_paiement ='en_retard';
                $membre->save();
            }
            return response()->json([
                'message'=>'Paiement en espèces enregistré avec succès',
                'id_utilisateur'=>$user->id,
                'id_tontine'=> $paiement->id_tontine,
                'montant'=> $paiement->montant,
                'mode_paiement'=> $paiement->mode_paiement,
                ], 201);

        }
        $paiement->id_tontine = $request->id_tontine;
        $paiement->id_utilisateur = $request->id_utilisateur;
        $paiement->montant = $request->montant;
        $paiement->periode = $request->periode;
        $paiement->mode_paiement = $request->mode_paiement;
        $paiement->date_versement = $request->date_versement;
        $paiement->save();
        return response()->json($paiement, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Paiements $paiements)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Paiements $paiements)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePaiementsRequest $request, Paiements $paiements)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Paiements $paiements)
    {
        //
    }
}
