<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    // Afficher et rechercher les réservations
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = DB::table('reservations');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('telephone', 'LIKE', "%{$search}%");
            });
        }

        $reservations = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.reservations', compact('reservations', 'search'));
    }

    // Supprimer une réservation
    public function destroy($id)
    {
        DB::table('reservations')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Réservation supprimée avec succès !');
    }
}
