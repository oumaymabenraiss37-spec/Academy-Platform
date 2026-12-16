<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:30',
            'formule' => 'required|in:Formule 1,Formule 2,Formule 3',
            'message' => 'nullable|string|max:2000',
        ]);

        Reservation::create($validated);

        return redirect('/#reservation')
            ->with('success', 'Votre réservation a été envoyée avec succès !');
    }
}
