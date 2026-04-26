<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index() {
        return Doctor::all();
    }

    public function store(Request $req) {
        return Doctor::create($req->all());
    }

}
