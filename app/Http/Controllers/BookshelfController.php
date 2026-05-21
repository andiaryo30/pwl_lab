<?php

namespace App\Http\Controllers;

use App\Models\Bookshelf;
use Illuminate\Http\Request;

class BookshelfController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['bookshelves'] = Bookshelf::all();
        return view('bookshelves.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bookshelves.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|max:10|unique:bookshelf,code',
            'name' => 'required|max:255',
        ]);

        Bookshelf::create($validated);
        $notification = array(
            'message' => 'Data rak buku berhasil ditambahkan',
            'alert-type' => 'success'
        );

        if ($request->save == true) {
            return redirect()->route('bookshelves')->with($notification);
        } else {
            return redirect()->route('bookshelves.create')->with($notification);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['bookshelf'] = Bookshelf::find($id);
        return view('bookshelves.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $bookshelf = Bookshelf::find($id);
        $validated = $request->validate([
            'code' => 'required|max:10|unique:bookshelf,code,' . $id,
            'name' => 'required|max:255',
        ]);

        Bookshelf::where('id', $id)->update($validated);
        $notification = array(
            'message' => 'Data rak buku berhasil diperbarui',
            'alert-type' => 'success'
        );
        return redirect()->route('bookshelves')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bookshelf = Bookshelf::findOrFail($id);

        $bookshelf->delete();
        $notification = array(
            'messages' => 'Data rak buku berhasil dihapus',
            'alert-type' => 'success'
        );
        return redirect()->route('bookshelves')->with($notification);
    }
}
