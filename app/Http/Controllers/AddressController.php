<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Address::where('user_id', Auth::id())->get();
        return view('addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('addresses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'street'   => 'required',
            'number'   => 'required',
            'city'     => 'required',
            'state'    => 'required',
            'zip_code' => 'required',
        ]);

        Address::create([...$request->only('street','number','complement','city','state','zip_code'), 'user_id' => Auth::id()]);

        return redirect()->route('addresses.index')->with('success', 'Endereço cadastrado!');
    }
}