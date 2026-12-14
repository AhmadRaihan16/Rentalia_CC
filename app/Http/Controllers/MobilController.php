<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MobilController extends Controller
{
    public function publicIndex()
    {
        $mobils = Mobil::where('deleted_at')->get();

        return view('customer.dashboard', compact('mobils'));
    }
    
    public function index()
    {
        $mobils = Mobil::all();

        return view('mobil.index', compact('mobils'));
    }

    public function store(Request $request)
    {
        $validator = $this->makeValidator($request, true);
        if ($validator->fails()) {
            return redirect()->route('mobil')
                ->withErrors($validator)
                ->withInput()
                ->with('open_add', true);
        }

        $filename = $this->storeFoto($request);

        Mobil::create([
            'user_id' => auth()->id(),
            'Plat_nomor' => $request->Plat_nomor,
            'Merk' => $request->Merk,
            'Jenis' => $request->Jenis,
            'Kapasitas' => $request->Kapasitas,
            'Harga' => $request->Harga,
            'Foto' => $filename,
        ]);

        return redirect()->route('mobil')->with('success', 'Berhasil menambahkan data mobil!');
    }

    public function update(Request $request, Mobil $mobil)
    {
        $validator = $this->makeValidator($request, false);
        if ($validator->fails()) {
            return redirect()->route('mobil')
                ->withErrors($validator)
                ->withInput()
                ->with('open_edit_id', $mobil->id);
        }

        $data = [
            'user_id' => auth()->id(),
            'Plat_nomor' => $request->Plat_nomor,
            'Merk' => $request->Merk,
            'Jenis' => $request->Jenis,
            'Kapasitas' => $request->Kapasitas,
            'Harga' => $request->Harga,
        ];

        if ($request->hasFile('Foto')) {
            Mobil::deleteFoto($mobil->Foto);
            $data['Foto'] = $this->storeFoto($request);
        }

        $mobil->update($data);

        return redirect()->route('mobil')->with('success', 'Data mobil Berhasil Di Update!');
    }

    private function makeValidator(Request $request, bool $fotoRequired)
    {
        return Validator::make($request->all(), [
            'Plat_nomor' => 'required',
            'Merk' => 'required',
            'Jenis' => 'required',
            'Kapasitas' => 'required',
            'Harga' => 'required',
            'Foto' => ($fotoRequired ? 'required|' : 'nullable|') . 'image|max:10240',
        ], [
            'Plat_nomor.required' => 'Plat Nomor Tidak Boleh Kosong!',
            'Merk.required' => 'Merk Tidak Boleh Kosong!',
            'Jenis.required' => 'Jenis Tidak Boleh Kosong!',
            'Kapasitas.required' => 'Kapasitas Tidak Boleh Kosong!',
            'Harga.required' => 'Harga Tidak Boleh Kosong!',
            'Foto.required' => 'Foto Tidak Boleh Kosong!',
            'Foto.image' => 'Foto harus format image!',
            'Foto.max' => 'Ukuran foto maksimal 10 MB!',
        ]);
    }

    private function storeFoto(Request $request): string
    {
        $file = $request->file('Foto');
        $filename = $file->hashName();
        $file->storeAs('mobil', $filename, Mobil::fotoDisk());

        return $filename;
    }
}