<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $publishers = Publisher::latest()->paginate(10);
        return view('publishers.index', compact('publishers'));
    }

    /**
     * Show the form for creating a new resource.
     * (Tidak kita gunakan karena form ada di halaman index)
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
            'name' => 'required|string|max:255|unique:publishers,name',
        ]);

        Publisher::create($request->all());

        return redirect()->route('publishers.index')
            ->with('success', 'Penerbit berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     * (Tidak kita gunakan untuk saat ini)
     */
    public function show(Publisher $publisher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Publisher $publisher)
    {
        return view('publishers.edit', compact('publisher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Publisher $publisher)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:publishers,name,' . $publisher->id,
        ]);

        $publisher->update($request->all());

        return redirect()->route('publishers.index')
            ->with('success', 'Penerbit berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publisher $publisher)
    {
        $publisher->delete();

        return redirect()->route('publishers.index')
            ->with('success', 'Penerbit berhasil dihapus.');
    }
}
