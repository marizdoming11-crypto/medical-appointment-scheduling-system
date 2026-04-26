<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function store(Request $request)
{
    $slot = TimeSlot::find($request->slot_id);

    if ($slot->is_booked) {
        return response()->json(['message' => 'Already booked']);
    }

    $appointment = Appointment::create([
        'patient_id' => $request->patient_id,
        'doctor_id' => $request->doctor_id,
        'slot_id' => $request->slot_id,
        'reason' => $request->reason,
        'status' => 'pending'
    ]);

    $slot->update(['is_booked' => true]);

    return $appointment;
}

}
