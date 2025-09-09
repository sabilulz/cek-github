<?php

namespace App\Http\Controllers;

use App\Models\patient;
use Illuminate\Http\Request;

class PatientsController extends Controller
{
    function index()
    {
        $patients = patient::all();
        return view('patients.index', compact('patients'));
    }

    function create()
    {
        return view('patients.create');
    }
}
