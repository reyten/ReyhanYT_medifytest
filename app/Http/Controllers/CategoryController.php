<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->kode) {
            $query->where('kode','like','%'.$request->kode.'%');
        }

        if ($request->nama) {
            $query->where('nama','like','%'.$request->nama.'%');
        }

        $data = $query->paginate(10);

        return view('categories.index', compact('data'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'=>'required|unique:categories',
            'nama'=>'required'
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index');
    }

    public function show(Category $category)
    {
        $category->load('masterItems');

        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'kode'=>'required',
            'nama'=>'required'
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index');
    }
    public function printPdf($id)
{
    $category = Category::with('items')->findOrFail($id);

    $pdf = PDF::loadView('categories.pdf', compact('category'));

    return $pdf->download('kategori_'.$category->kode.'.pdf');
}

}

