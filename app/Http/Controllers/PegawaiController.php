<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Symfony\Polyfill\Uuid\Uuid;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Bagian;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;


class PegawaiController extends Controller
{
    public function index() 
    {
        $pegawai = Pegawai::with('user')->get();

        $pegawai = Pegawai::all();
        return view('pegawai.index', compact('pegawai'));
    }

    public function create() 
    {
        $bagians = Bagian::all();
        return view('pegawai.create', compact('bagians'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'nama_pegawai'  => 'required',
            'bagian_id'     => 'required|exists:bagians,id',
            'email'         => 'required|email|unique:users,email',
            'foto'          => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nik'           => 'required|numeric|unique:pegawais,nik',
            'alamat'        => 'required',
            'umur'          => 'required',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir'  => 'required',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
        ],[
            'nama_pegawai.required'     => 'Nama pegawai harus di isi',
            'bagian_id.required'        => 'Bagian harus di isi',
            'bagian_id.exists'          => 'Bagian tidak ditemukan',
            'email.required'            => 'Email harus di isi',
            'email.email'               => 'Email harus berupa email @',
            'email.unique'              => 'Email sudah terdaftar',
            'foto.required'             => 'Foto harus di isi',
            'foto.image'                => 'Foto harus berupa gambar',
            'foto.mimes'                => 'Foto harus berupa jpeg, png, jpg, gif, svg',
            'nik.required'              => 'NIK harus di isi',
            'nik.numeric'               => 'NIK harus berupa angka',
            'nik.unique'                => 'NIK sudah terdaftar',
            'alamat.required'           => 'Alamat harus di isi',
            'umur.required'             => 'Umur harus di isi',
            'umur.numeric'              => 'Umur harus berupa angka',    
            'tanggal_lahir.required'    => 'Tanggal lahir harus di isi',
            'tempat_lahir.required'     => 'Tempat lahir harus di isi',
            'jenis_kelamin.required'    => 'Jenis kelamin harus di isi',
            'jenis_kelamin.in'          => 'Jenis kelamin harus laki - laki atau perempuan',
        ]);

        $foto = $request->file('foto');
        $fileName = Str::uuid() . '.' . $foto->getClientOriginalExtension();

        Storage::disk('public')->putFileAs('foto_pegawai', $foto, $fileName);

        $newRequest = $request->all();
        $newRequest['foto'] = $fileName;

        $newData = Pegawai::create($newRequest);
        $user = User::Create([
            'name' => $newData->nama_pegawai,
            'email' => $request->email,
            'password' => Hash::make('password'),
            'pegawai_id' => $newData->id,
        ]);
        $newData->user_id = $user->id;
        $newData->save();

        Alert::toast('Data berhasil ditambahkan', 'success');
        return redirect()->route('pegawai.index');
    }

    public function edit(String $id) {
        $pegawai = Pegawai::find($id);
        $bagians = Bagian::all();
        return view('pegawai.edit', compact('pegawai', 'bagians' ));

    }

    public function update(Request $request, Pegawai $pegawai) {
        // dd($pegawai->toArray()); #cek

        $request->validate([
            'nama_pegawai'  => 'required',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nik'           => 'required|numeric|unique:pegawais,nik,' .$pegawai->id,
            'alamat'        => 'required',
            'umur'          => 'required',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir'  => 'required',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            
        ],[
            'nama_pegawai.required'     => 'Nama pegawai harus di isi',
            'foto.nullable'             => 'Foto harus di isi',
            'foto.image'                => 'Foto harus berupa gambar',
            'foto.mimes'                => 'Foto harus berupa jpeg, png, jpg, gif, svg',
            'nik.required'              => 'NIK harus di isi',
            'nik.numeric'               => 'NIK harus berupa angka',
            'nik.unique'                => 'NIK sudah terdaftar',
            'alamat.required'           => 'Alamat harus di isi',
            'umur.required'             => 'Umur harus di isi',
            'umur.numeric'              => 'Umur harus berupa angka',    
            'tanggal_lahir.required'    => 'Tanggal lahir harus di isi',
            'tempat_lahir.required'     => 'Tempat lahir harus di isi',
            'jenis_kelamin.required'    => 'Jenis kelamin harus di isi',
            'jenis_kelamin.in'          => 'Jenis kelamin harus laki - laki atau perempuan',
        ]);

        $fileName = $pegawai->foto;
        $foto = $request->file('foto');

        if ($foto) {
            $fileName = Str::uuid() . '.' . $foto->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('foto_pegawai', $foto, $fileName);
        } else {
            $fileName = $pegawai->foto;
        }

        $newRequest = $request->except('nik');
        $newRequest['foto'] = $fileName;

        $pegawai->update($newRequest); #salah satu kolom tidak bisa diubah dan versi singkat

        Alert::success('Berhasil', 'Data berhasil diupdate');
        return redirect()->route('pegawai.index');
    }

    public function destroy(String $id) {
        $pegawai =Pegawai::find($id);

        if($pegawai->foto != null) {
            Storage::disk('public')->delete('foto_pegawai/' . $pegawai->foto);
        }

        $pegawai->delete();

        Alert::success('Berhasil', 'Data berhasil dihapus');
        return redirect()->route('pegawai.index');
    }
}
