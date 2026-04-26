<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function store(Request $request)
{
    $schedule = Schedule::create($request->all());

    $start = Carbon::parse($request->start_time);
    $end = Carbon::parse($request->end_time);

    while ($start < $end) {
        TimeSlot::create([
            'schedule_id' => $schedule->id,
            'time' => $start,
        ]);
        $start->addMinutes(15);
    }

    return $schedule;
}

}
