<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Payment;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $reservations = Reservation::leftJoin('payments', 'reservations.ReservationID', '=', 'payments.ReservationID')
            ->select('reservations.*', 'payments.Amount')
            ->get();

        $users = User::all();

        return view('page.dashboard', compact('reservations', 'users'));
    }

    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        $validatedData = $request->validate([
            'CheckIn'  => 'required|date',
            'CheckOut' => 'required|date|after_or_equal:CheckIn',
            'Status'   => 'required|in:active,canceled',
        ]);

        $reservation->CheckIn  = $validatedData['CheckIn'];
        $reservation->CheckOut = $validatedData['CheckOut'];
        $reservation->Status   = $validatedData['Status'];
        $reservation->save();

        return response()->json(['message' => 'Rezervacija uspešno ažurirana']);
    }

    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        Payment::where('ReservationID', $id)->delete();
        $reservation->delete();

        return redirect()->route('dashboard')
                         ->with('success', 'Rezervacija uspešno obrisana.');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'Email' => 'required|email',
            'Phone' => 'nullable|string|max:20',
        ]);

        $user->Email = $validated['Email'];
        $user->Phone = $validated['Phone'];
        $user->save();

        return response()->json(['message' => 'Korisnik ažuriran uspešno.']);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('dashboard')
                         ->with('success', 'Korisnik uspešno obrisan.');
    }
}
