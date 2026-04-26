<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AppointmentController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/doctors', [DoctorController::class, 'index']);
Route::post('/doctors', [DoctorController::class, 'store']);
Route::put('/doctors/{id}', [DoctorController::class, 'update']);
Route::delete('/doctors/{id}', [DoctorController::class, 'destroy']);

Route::post('/schedules', [ScheduleController::class, 'store']);
Route::get('/schedules/{doctorId}', [ScheduleController::class, 'getByDoctor']);

Route::post('/appointments', [AppointmentController::class, 'store']);
Route::get('/appointments/patient/{id}', [AppointmentController::class, 'patientAppointments']);
Route::get('/appointments', [AppointmentController::class, 'all']);
Route::put('/appointments/{id}', [AppointmentController::class, 'updateStatus']);
