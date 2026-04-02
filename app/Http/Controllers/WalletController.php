<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
    public function show()
    {
        $user = auth('api')->user();

        return response()->json([
            'solde' => $user->solde,
        ]);
    }

    public function spend(Request $request)
    {
        $data = $request->only(['montant']);

        $validator = Validator::make($data, [
            'montant' => ['required', 'integer', 'min:10'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = auth('api')->user();
        $montant = $data['montant'];

        if ($montant > $user->solde) {
            return response()->json(['message' => 'Solde insuffisant'], 422);
        }

        $user->solde -= $montant;
        $user->save();

        return response()->json(['solde' => $user->solde]);
    }
}
