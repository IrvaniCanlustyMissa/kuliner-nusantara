<?php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use Illuminate\Http\Request;

class KulinerController extends Controller
{

    public function home(Request $request)
    {
        $kuliners = Kuliner::where(
            'judul',
            'like',
            '%'.$request->search.'%'
        )->get();

        return view(
            'home',
            compact('kuliners')
        );
    }


    public function detail(Kuliner $kuliner)
    {
        return view(
            'detail',
            compact('kuliner')
        );
    }


    public function index(Request $request)
    {
        $kuliners = Kuliner::where(
            'judul',
            'like',
            '%'.$request->search.'%'
        )->get();

        return view(
            'admin.index',
            compact('kuliners')
        );
    }


    public function create()
    {
        return view('admin.create');
    }


    public function store(Request $request)
{

    $request->validate([
        'judul' => 'required|min:5|max:100',
        'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'deskripsi' => 'required|min:20',
        'author' => 'required|min:3|max:50',
        'tanggal' => 'required|date',
    ],[
        'judul.required' => 'Nama kuliner wajib diisi',
        'judul.min' => 'Nama kuliner terlalu pendek',

        'gambar.required' => 'Gambar wajib dimasukkan',
        'gambar.image' => 'File harus berupa gambar',

        'deskripsi.required' => 'Deskripsi wajib diisi',
        'deskripsi.min' => 'Deskripsi minimal 20 karakter',

        'author.required' => 'Nama penulis wajib diisi',

        'tanggal.required' => 'Tanggal wajib diisi',
    ]);


    $gambar = $request
    ->file('gambar')
    ->store('gambar','public');


    Kuliner::create([
        'judul' => $request->judul,
        'gambar' => $gambar,
        'deskripsi' => $request->deskripsi,
        'author' => $request->author,
        'tanggal' => $request->tanggal,
    ]);

        return redirect('/admin');
    }


    public function edit(Kuliner $kuliner)
    {
        return view(
            'admin.edit',
            compact('kuliner')
        );
    }


    public function update(
        Request $request,
        Kuliner $kuliner
    )
    {

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'author' => $request->author,
            'tanggal' => $request->tanggal,
        ];


        if($request->hasFile('gambar')){

            $data['gambar'] =
            $request
            ->file('gambar')
            ->store(
                'gambar',
                'public'
            );
        }


        $kuliner->update($data);


        return redirect('/admin');
    }



    public function destroy(Kuliner $kuliner)
    {
        $kuliner->delete();

        return redirect('/admin');
    }

}