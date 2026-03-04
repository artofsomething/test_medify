<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;
use App\Models\KategoriItem;
use Storage;
use App\Exports\MasterItemExport;
use Maatwebsite\Excel\Facades\Excel;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        if (!empty($hargamin)) $data_search = $data_search->where('harga_beli', '>=', $hargamin)->where('harga_beli', '<=', $hargamax);

        $data_search = $data_search->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier','foto')->orderBy('id')->get();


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
            $item = MasterItem::find($id);
        }
        $data['kategori'] = KategoriItem::get();
        $data['item'] = $item;
        $data['method'] = $method;
        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('kategoris')->where('kode', $kode)->first();
        $data['kategori'] = KategoriItem::get();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        try{
            if ($method == 'new') {
                $data_item = new MasterItem;
                $kode = MasterItem::count('id');
                $kode = $kode + 1;
                $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

                if($request->hasFile('image')){
                    $image = $request->file('image');
                    $imageName = $kode.'_'.time().'.'.$image->getClientOriginalExtension();
                    $image->storeAs('public/items',$imageName);
                    $data_item->foto = 'items/'.$imageName;
                }

                sleep(3);
            } else {
                $data_item = MasterItem::find($id);
                $kode = $data_item->kode;

                if($request->hasFile('image')){
                    if($data_item->foto && Storage::exists('public/'.$data_item->foto)){
                        Storage::delete('public/'.$data_item->foto);
                    }
                    $image = $request->file('image');
                    $imageName = $kode.'_'.time().'.'.$image->getClientOriginalExtension();
                    $image->storeAs('public/items',$imageName);
                    $data_item->foto = 'items/'.$imageName;
                }
            }
            $data_item->item_kategori = $request->item_kategori;
            $data_item->nama = $request->nama;
            $data_item->harga_beli = $request->harga_beli;
            $data_item->laba = $request->laba;
            $data_item->kode = $kode;
            $data_item->supplier = $request->supplier;
            $data_item->jenis = $request->jenis;
            $data_item->save();

            return redirect('master-items');
        }catch(\Exception $e){
            return redirect('master-items')->with('error','Failed to add Master Items');
        }
    }

    public function delete($id)
    {
        $data_items = MasterItem::find($id);
        if($data_items->foto){
            Storage::delete('public/'.$data_items->foto);
        }
        $data_items->delete();
        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }

    public function exportExcel()
    {
        $items    = MasterItem::with('kategoris')->get();
        $fileName = 'master-items-' . date('d-m-Y') . '.xlsx';

        return Excel::download(new MasterItemExport($items), $fileName);
    }

    // Export with filter
    public function exportExcelFilter(Request $request)
    {
        $items = MasterItem::with('kategoris');

        if (!empty($request->kode)) {
            $items->where('kode', 'like', '%' . $request->kode . '%');
        }

        if (!empty($request->nama)) {
            $items->where('nama', 'like', '%' . $request->nama . '%');
        }

        $items    = $items->get();
        $fileName = 'master-items-' . date('d-m-Y') . '.xlsx';

        return Excel::download(new MasterItemExport($items), $fileName);
    }
}
