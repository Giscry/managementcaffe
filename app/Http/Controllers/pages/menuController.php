<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\menuModel;
use Illuminate\Support\Facades\File;


class menuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = menuModel::all();
        return view('pages.menu', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'gambar' => 'required'
        ]);

        $data = $request->all();
        if ($request->hasFile('gambar')) {
            $fileName = time() . '.' . $request->file('gambar')->getClientOriginalExtension();
            $request->file('gambar')->move(public_path('images'), $fileName);
            $data['gambar'] = $fileName;
        }

        $menu = menuModel::create($data);

        if($menu){
            return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan');
        }else{
            return redirect()->route('menu.index')->with('error', 'Menu gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    { 
        $data = menuModel::find($id);
        return view('pages.menu.view', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = menuModel::find($id);
        return view('pages.menu.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'nama_menu' => 'required',
        'harga' => 'required',
        'stok' => 'required',
    ]);

    $data1 = $request->all();
    $data = menuModel::find($id);

    if ($request->hasFile('gambar')) {
        $gambarPath = public_path('images/' . $data->gambar);
        if (File::exists($gambarPath)) {
            File::delete($gambarPath);
        }

        $fileName = time() . '.' . $request->file('gambar')->getClientOriginalExtension();
        $request->file('gambar')->move(public_path('images'), $fileName);
        $data1['gambar'] = $fileName;
    }

    $data->update($data1);
    return redirect()->route('menu.index')->with('success', 'Menu berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $data = menuModel::find($id);
         $gambarPath = public_path('images/' . $data->gambar);
         if (File::exists($gambarPath)) {
            File::delete($gambarPath);
    }
    $data->delete();
    return back()->with('success', 'Menu berhasil dihapus');
    }
}