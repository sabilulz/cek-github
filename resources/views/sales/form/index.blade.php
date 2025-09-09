@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('master-items')}}" class="btn btn-secondary">Kembali ke Penjualan</a>
            </div>
            <div class="card">

                @if($method == 'new')
                <div class="card-header">Penjualan Baru</div>
                @else
                <div class="card-header">Edit Penjualan</div>
                @endif

                <div class="card-body">
                    @include('sales.form.form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection