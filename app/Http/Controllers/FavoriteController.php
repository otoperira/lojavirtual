<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::with('product')->where('user_id', Auth::id())->get();
        return view('favorites.index', compact('favorites'));
    }

    public function add($id)
    {
        Favorite::firstOrCreate(['user_id' => Auth::id(), 'product_id' => $id]);
        return back()->with('success', 'Adicionado aos favoritos!');
    }

    public function remove($id)
    {
        Favorite::where('user_id', Auth::id())->where('product_id', $id)->delete();
        return back()->with('success', 'Removido dos favoritos!');
    }
}