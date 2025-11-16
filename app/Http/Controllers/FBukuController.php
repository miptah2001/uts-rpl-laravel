<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;

class FBukuController extends Controller
{
    public function index()
    {
        //$buku = Buku::latest()->paginate(12);
        $query = Buku::query();

        // filter kategori
        if(request()->has('kategori') && request('kategori') != ''){
            $query->where('kategori_id', request('kategori'));
        }
        // filter penerbit
        if(request()->has('penerbit') && request('penerbit') != ''){
            $query->where('penerbit_id', request('penerbit'));
        }
        // filter search

        if (request()->has('search')) {
            $query->where(function ($q) {
                 $q->where('judul', 'like', '%' . request('search') . '%')
                     ->orWhere('pengarang', 'like', '%' . request('search') . '%');
    });
}

        $allBuku = $query->paginate(6);
        $allkategori  = Kategori::all();
        $penerbit = Penerbit::all();
        return view('frontend.index',compact('allBuku','allkategori','penerbit'));
    }
   public function detail_buku($id)
{
    $buku = Buku::with(['penerbit', 'kategori'])->findOrFail($id);
    return view('frontend.detail_buku', compact('buku'));
}
}
