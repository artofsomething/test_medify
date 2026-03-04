@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('master-items/form/new')}}" class="btn btn-secondary">+ Master Items Baru</a>
                <a href="{{url('kategori-items/')}}" class="btn btn-secondary">Data Kategori Items</a>
                <a href="{{ route('master_item.exportExcel') }}" 
                    class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>

                    {{-- Export with current filter --}}
                    <a href="{{ route('master_item.exportExcelFilter') }}?kode={{ request('kode') }}&nama={{ request('nama') }}" 
                    class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Export Filtered Excel
                    </a>
            </div>
            <div class="card">
                <div class="card-header">Daftar Master Items</div>

                <div class="card-body">
                    @include('master_items.index.filter')
                    @include('master_items.index.table')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@include('master_items.index.js')
@endsection