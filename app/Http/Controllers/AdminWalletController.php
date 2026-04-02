<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminWalletController extends Controller
{
    public function credit(Request $request, User $user)
    {
        $data = $request->only(['montant']);

        $validator = Validator::make($data, [
            'montant' => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->solde = ($user->solde ?? 0) + $data['montant'];
        $user->save();

        return response()->json(['solde' => $user->solde]);
    }

    public function debit(Request $request, User $user)
    {
        $data = $request->only(['montant']);

        $validator = Validator::make($data, [
            'montant' => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $montant = $data['montant'];
        $soldeActuel = $user->solde ?? 0;

        if ($soldeActuel - $montant < 0) {
            return response()->json(['message' => 'Solde insuffisant pour ce débit'], 422);
        }

        $user->solde = $soldeActuel - $montant;
        $user->save();

        return response()->json(['solde' => $user->solde]);
    }
}
