<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasterItemsController extends Controller
{
    public function index()
    {
        $data = MasterItem::orderBy('id')->get();

    return view('master_items.index.index', compact('data'));
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (!empty($kode)) $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        if (!empty($hargamin)) {
            $data_search->where('harga_beli', '>=', $hargamin)
                        ->where('harga_beli', '<=', $hargamax);
        }

        $data_search = $data_search
            ->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto')
            ->orderBy('id')
            ->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
    $item = new MasterItem(); 
} else {
    $item = MasterItem::find($id);
}

        return view('master_items.form.index', [
            'item' => $item,
            'method' => $method
        ]);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    // =========================
    // STEP 4 — UPLOAD LOGIC
    // =========================
    public function formSubmit(Request $request, $method, $id = 0)
    {
        // VALIDASI
        $request->validate([
            'nama'        => 'required|string',
            'harga_beli' => 'required|numeric',
            'laba'        => 'required|numeric',
            'supplier'    => 'required|string',
            'jenis'       => 'required|string',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($method == 'new') {
            $data_item = new MasterItem;

            $kode = MasterItem::count('id') + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);
        } else {
            $data_item = MasterItem::find($id);
            $kode = $data_item->kode;
        }

        // DATA UTAMA
        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;
       
        // LOGIC UPLOAD FOTO
      
        if ($request->hasFile('foto')) {

            // hapus foto lama (jika edit)
            if ($method != 'new' && $data_item->foto) {
                Storage::disk('public')->delete($data_item->foto);
            }

            // simpan foto baru
            $path = $request->file('foto')->store('master_items', 'public');
            $data_item->foto = $path;
        }

        $data_item->save();

        return redirect('master-items');
    }

    public function delete($id)
    {
        $item = MasterItem::find($id);

        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }

        $item->delete();
        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach ($data as $item) {
            $kode = str_pad($item->id, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];
        return $array[rand(0, 4)];
    }

    private function getRandomJenis()
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];
        return $array[rand(0, 4)];
    }

    public function create()
{
    $categories = Category::all();
    return view('master_items.index', compact('categories'));
}

public function edit($id)
{
    $item = MasterItem::findOrFail($id);
    $categories = Category::all();

    return view('master_items.index', compact('item','categories'));
}

public function store(Request $request)
{
    // 1. Validasi
    $request->validate([
        'kode' => 'required|unique:master_items',
        'nama' => 'required',
        'categories' => 'nullable|array'
    ]);


    // 2. Simpan item dulu
    $item = MasterItem::create([
        'kode'       => $request->kode,
        'nama'       => $request->nama,
        'jenis'      => $request->jenis,
        'harga_beli' => $request->harga_beli,
        'supplier'   => $request->supplier,
        'foto'       => $request->foto ?? null,
    ]);


    // 3. Simpan relasi kategori (pivot)
    if ($request->has('categories')) {

        $item->categories()->sync($request->categories);

    }


    return redirect()->route('master-items.index')
                     ->with('success','Data berhasil disimpan');
}

public function update(Request $request, $id)
{
    $item = MasterItem::findOrFail($id);


    // 1. Validasi
    $request->validate([
        'kode' => 'required',
        'nama' => 'required',
        'categories' => 'nullable|array'
    ]);


    // 2. Update item
    $item->update([
        'kode'       => $request->kode,
        'nama'       => $request->nama,
        'jenis'      => $request->jenis,
        'harga_beli' => $request->harga_beli,
        'supplier'   => $request->supplier,
        'foto'       => $request->foto ?? $item->foto,
    ]);


    // 3. Update relasi kategori
    if ($request->has('categories')) {

        $item->categories()->sync($request->categories);

    } else {

        // Kalau tidak pilih apa-apa → hapus relasi
        $item->categories()->detach();

    }


    return redirect()->route('master-items.index')
                     ->with('success','Data berhasil diupdate');
}

}
