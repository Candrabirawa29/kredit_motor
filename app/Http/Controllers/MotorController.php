<?php

namespace App\Http\Controllers;

use App\Models\Motor;

class MotorController extends Controller
{
    public function index()
    {
        return Motor::all();
    }
}
