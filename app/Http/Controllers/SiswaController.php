<?php

namespace App\Http\Controllers;

//import model product
use App\Models\siswa;

//import return type View
use Illuminate\View\View;

//import return type redirectResponse
use Illuminate\Http\RedirectResponse;

//import Http Request
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index(): View
    {
        //get all products
        $siswas = siswa::latest()->paginate(10);

        //render view with products
        return view('siswas.index', compact('siswas'));
    }

    /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        return view('siswas.create');
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        //validate form
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'nama' => 'required|min:5',
            'kelas' => 'required|min:5',
            'NIS' => 'required|numeric',
            'alamat' => 'required|string|min:10'
        ]);

        //upload image
        $image = $request->file('foto');
        $image->storeAs('siswas', $image->hashName());

        //create siswa
        siswa::create([
            'foto' => $image->hashName(),
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'NIS' => $request->NIS,
            'alamat' => $request->alamat
        ]);

        //redirect to index
        return redirect()->route('siswas.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }
}