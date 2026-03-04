@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('master-items')}}" class="btn btn-secondary">Kembali ke Daftar Item</a>
            </div>
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Master Item</div>

                <div class="card-body">
                    <table>
                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td>{{$data->nama}}</td>
                        </tr>
                        <tr>
                            <th>Harga Beli</th>
                            <td>:</td>
                            <td>{{$data->harga_beli}}</td>
                        </tr>
                        <tr>
                            <th>Laba</th>
                            <td>:</td>
                            <td>{{$data->laba}}</td>
                        </tr>
                        <tr>
                            <th>Harga Jual</th>
                            <td>:</td>
                            <td>{{$data->harga_beli + $data->harga_beli * $data->laba / 100 }}</td>
                        </tr>
                        <tr>
                            <th>Supplier</th>
                            <td>:</td>
                            <td>{{$data->supplier}}</td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td>:</td>
                            <td>{{$data->jenis}}</td>
                        </tr>
                    </table>

                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">Tambah Kategori</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{route('kategori_item.attachItemMaster')}}" method="POST">
                                @csrf
                                <input type="hidden" name="master_item_id" value="{{$data->id}}">
                                <div class="row">
                                    <div class="col-md-8">
                                        <select name="kategori_item_id" class="form-control">
                                            <option value="">--Pilih Kategori--</option>
                                            @foreach($kategori as $k)
                                                @if(!$data->kategoris->contains($k->id))
                                                <option value="{{$k->id}}">{{$k->kode}} : {{$k->nama}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-plus"></i>Tambah
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header">
                            <h6>Kategori Item</h6>
                        </div>
                        <div class="card-body">
                            @if($data->kategoris->isEmpty())
                                <p class="text-muted text-center">Belum ada kategori</p>
                            @endif
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data->kategoris as $index => $kategori)
                                        <tr>
                                            <td>{{$index +1}}</td>
                                            <td>{{$kategori->kode}}</td>
                                            <td>{{$kategori->nama}}</td>
                                            <td>
                                                <form action="{{route('kategori_item.detachItemMaster')}}" method="POST" onsubmit="return confirm('Hapus Kategori Ini?')">
                                                    @csrf
                                                    @method('delete')
                                                    <input type="hidden" name="master_item_id" value="{{$data->id}}">
                                                    <input type="hidden" name="kategori_id" value="{{$kategori->id}}">
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>Hapus
                                                    </button>
                                                </form>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <a class="btn btn-info" href="{{url('master-items/form/edit')}}/{{$data->id}}">Edit</a>
                    <a class="btn btn-danger" href="{{url('master-items/delete')}}/{{$data->id}}" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection