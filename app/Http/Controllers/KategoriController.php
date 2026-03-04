<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriItem;
use App\Models\MasterItem;
use Barryvdh\DomPDF\Facade\Pdf;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategori_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
       
        $data_search =KategoriItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');

        $data_search = $data_search->select('kode', 'nama')->orderBy('id')->get();


        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = KategoriItem::find($id);
        }
        $data['kategori'] = KategoriItem::get();
        $data['item'] = $item;
        $data['method'] = $method;
        return view('kategori_items.form.index', $data);
    }

    public function singleView($kode)
    {

        $data['data'] = KategoriItem::with('masterItems')->where('kode', $kode)->first();
        $data['masterItems'] = MasterItem::orderBy('nama')->get();
        return view('kategori_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        
        try{
            if ($method == 'new') {
                $data_item = new KategoriItem;
                $kode = KategoriItem::count('id');
                $kode = $kode + 1;
                $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
                sleep(3);
            } else {
                $data_item = KategoriItem::find($id);
                $kode = $data_item->kode;

            }
            $data_item->kode = $kode;
            $data_item->nama = $request->nama;
            $data_item->save();

            return redirect('kategori-items');
        }catch(\Exception $e){
            dd($e);
            return redirect('kategori-items')->with('error','Failed to add/update Kategori Items');
        }
    }

    public function delete($id)
    {
        $data_items = Ka†egoriItem::find($id)->delete();
        return redirect('kategori-items');
    }


    public function attachItem(Request $request){
        try{
            $kategori = KategoriItem::findOrFail($request->kategori_id);
            if($kategori->masterItems()->where('master_item_id',$request->master_item_id)->exists()){
                return redirect()->back()->with('error','Item sudah dalam kategori ini');
            }
            $kategori->masterItems()->attach($request->master_item_id);
            return redirect()->back()->with('success','Item sudah di masukan ke dalam kategori');
        }catch(\Exception $e){
            return redirect()->back()->with('error','Terjadi kesalahan!'.$e->getMessage());
        }
    }

    public function detachItem(Request $request){
        try{
            $kategori = KategoriItem::findOrFail($request->kategori_id);
            $kategori->masterItems()->detach($request->master_item_id);
            return redirect()->back()->with('success','Item sudah di keluarkan dari kategori ini!');
        }catch(\Exception $e){
            return redirect()->back()->with('error','Terjadi kesalahan!'.$e->getMessage());
        }
    }

    public function attachItemMaster(Request $request){
       try{
            $item = MasterItem::findOrFail($request->master_item_id);
            if($item->kategoris()->where('kategori_id',$request->kategori_item_id)->exists()){
                return redirect()->back()->with('error','Kategori sudah di tambahkan!');
            }
            $item->kategoris()->attach($request->kategori_item_id);
            return redirect()->back()->with('success','Kategori berhasil di tambahkan');
        }catch(\Exception $e){
            return redirect()->back()->with('error','Terjadi kesalahan!'.$e->getMessage());
        }
    }

    public function detachItemMaster(Request $request){
        try{
            $item = MasterItem::findOrFail($request->master_item_id);
            $item->kategoris()->detach((int)$request->kategori_id);
            return redirect()->back()->with('success','Kategori berhasil di hapus!');
        }catch(\Exception $e){
            return redirect()->back()->with('error','Terjadi kesalahan!'.$e->getMessage());
        }
    }

    public function printPdf($id)
    {
        $data = KategoriItem::with('masterItems')->findOrFail($id);

        $pdf = Pdf::loadView('kategori_items.single.print', compact('data'))
                ->setPaper('a4', 'landscape'); // or 'portrait'

        // To download
        // return $pdf->download('kategori-'.$data->kode.'.pdf');

        // To view in browser
        return $pdf->stream('kategori-'.$data->kode.'.pdf');
    }
}
