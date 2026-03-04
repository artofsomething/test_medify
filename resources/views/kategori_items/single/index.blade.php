@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">

            {{-- Back Button --}}
            <div class="form-group mb-2">
                <a href="{{url('kategori-items')}}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Kategori
                </a>
                <a href="{{route('kategori_item.print', $data->id)}}" 
                    class="btn btn-success btn-sm"
                    target="_blank">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
            </div>

            {{-- Flash Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Kategori Detail --}}
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detail Kategori Item</h5>
                    <div>
                        <a href="{{url('kategori-items/form/edit')}}/{{$data->id}}" 
                           class="btn btn-info btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{url('kategori-items/delete')}}/{{$data->id}}" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this kategori?');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="150">Kode</th>
                            <td width="10">:</td>
                            <td>{{$data->kode}}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td>{{$data->nama}}</td>
                        </tr>
                        <tr>
                            <th>Total Item</th>
                            <td>:</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{$data->masterItems->count()}} Item
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Attach Master Item --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-plus-circle"></i> Tambah Master Item</h6>
                </div>
                <div class="card-body">
                    <form action="{{route('kategori_item.attachItemMaster')}}" method="POST">
                        @csrf
                        <input type="hidden" name="kategori_item_id" value="{{$data->id}}">
                        <div class="row">
                            <div class="col-md-8">
                                <select name="master_item_id" class="form-control">
                                    <option value="">-- Pilih Master Item --</option>
                                    @foreach($masterItems as $item)
                                        {{-- Only show items that are not yet attached --}}
                                        @if(!$data->masterItems->contains($item->id))
                                            <option value="{{$item->id}}">
                                                {{$item->kode}} - {{$item->nama}}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-plus"></i> Tambah Item
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- List Connected Master Items --}}
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-list"></i> Daftar Master Item</h6>
                </div>
                <div class="card-body">
                    @if($data->masterItems->isEmpty())
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-inbox fa-3x mb-2"></i>
                            <p>Belum ada master item yang terhubung</p>
                        </div>
                    @else
                        <table class="table table-bordered table-hover" id="table-items">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Harga Beli</th>
                                    <th>Laba</th>
                                    <th>Harga Jual</th>
                                    <th>Supplier</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data->masterItems as $index => $item)
                                    <tr>
                                        <td>{{$index + 1}}</td>
                                        <td>{{$item->kode}}</td>
                                        <td>{{$item->nama}}</td>
                                        <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                        <td>{{$item->laba}}%</td>
                                        <td>Rp {{ number_format($item->harga_beli + $item->harga_beli * $item->laba / 100, 0, ',', '.') }}</td>
                                        <td>{{$item->supplier}}</td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                {{-- View Button --}}
                                                <a href="{{url('master-items/view')}}/{{$item->id}}" 
                                                   class="btn btn-warning btn-sm">
                                                    View
                                                </a>

                                                {{-- Detach Button --}}
                                                <form action="{{route('kategori_item.detachItemMaster')}}" 
                                                      method="POST"
                                                      onsubmit="return confirm('Hapus item ini dari kategori?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="kategori_id" value="{{$data->id}}">
                                                    <input type="hidden" name="master_item_id" value="{{$item->id}}">
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                       Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#table-items').DataTable({
            ordering: true,
            pageLength: 10,
        });
    });
</script>
@endpush