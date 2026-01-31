<?php

namespace App\Http\Controllers;
use App\Models\Client;

use Illuminate\Http\Request;

class CribsController extends Controller
{
    //
public function index()
    {
        $clients = Client::cribsClients();

        return view('crib.cribs_report', compact('clients'));
    }




}
