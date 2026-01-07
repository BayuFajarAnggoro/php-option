@extends('layouts.master')

@section('content')

@push('css')
<style>
    .btn-tab {
        border-radius: 0;
    }

    .tab-active {
        border-bottom: 3px solid #e5a11d;
        color: black !important;
    }
</style>
@endpush

@php
$AdminPusat = Auth::user()->IDTravel == '' ? true : false;
@endphp

<div class="main-panel">
    <div class="content-wrapper pb-0">
        <a href="{{ url('admin/Monitoring') }}" class="btn btn-primary btn-sm mb-2">
            <i style="font-size: 12px;" class="fa fa-arrow-left"></i> Kembali
        </a>
        <div class="row">
            <div class="col-md-12 stretch-card grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between flex-wrap">
                            <form action="" class="col-md-12 mb-3">
                                <input type="hidden" id="id" name="id" value="{{ base64_encode($IDPaket) }}">
                                <button type="submit" value="Detail" name="type" class="btn btn-lg text-black-50 btn-tab {{ $type == 'Detail' ? 'tab-active' : '' }}">Detil Paket</button>
                                <button type="submit" value="Tracking" name="type" class="btn btn-lg text-black-50 btn-tab {{ $type == 'Tracking' ? 'tab-active' : '' }}">Live Tracking</button>
                                <button type="submit" value="Jamaah" name="type" class="btn btn-lg text-black-50 btn-tab {{ $type == 'Jamaah' ? 'tab-active' : '' }}">Jamaah</button>
                                <button type="submit" value="Pembayaranjamaah" name="type" class="btn btn-lg text-black-50 btn-tab {{ $type == 'Pembayaranjamaah' ? 'tab-active' : '' }}">Pembayaran</button>
                                <button type="submit" value="Pembayaranharomain" name="type" class="btn btn-lg text-black-50 btn-tab {{ $type == 'Pembayaranharomain' ? 'tab-active' : '' }}">Haromain</button>
                            </form>

                            <div class="col-md-12">
                                <form id="form-default" method="post">
                                    @if ($AdminPusat)
                                        <button type="submit" class="btn btn-primary float-right mb-3">Simpan Perubahan</button>
                                    @endif
                                    <input type="hidden" name="IDPaket" value="{{ $IDPaket }}">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover" id="datatable">
                                            <thead>
                                                <tr class="table-active">
                                                    <th>No</th>
                                                    <th>Nama Jamaah</th>
                                                    <th>Nominal</th>
                                                    <th style="width: 30px;">Terbayar</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($jamaah)
                                                    @foreach ($jamaah as $key => $row)
                                                        <tr>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ $row->NamaJamaah }}</td>
                                                            <td>{{ formatCurrency($row->NominalPaid) }}</td>
                                                            <td class="text-center">
                                                                <input type="checkbox" name="IsPaid[{{ $row->IDPerson }}]" {{ $row->IsPaid == 1 ? 'checked' : '' }} {{ $AdminPusat ? '' : 'disabled' }}>
                                                                <input type="hidden" name="IDPerson[{{ $row->IDPerson }}]">
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td class="text-center" colspan="5">Tidak ada data</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> {{-- content-wrapper --}}
</div> {{-- main-panel --}}

@endsection
@push('js')
<script>
$(document).ready(function() {
    $("#form-default").submit(function(e) {
        e.preventDefault();
        const formData = new FormData($("#form-default")[0]);
        $.ajax({
            url: `${baseURL}admin/Monitoring/setpaid`,
            type: 'POST',
            headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            data: formData,
            success: function(res) {

                if (res.status) {
                    toast('success', res.message)
                } else {
                    toast('error', res.message)
                }
            },
            error: function(xhr, status, error) {
                toast('error', 'Sistem Error')
            }
        });
    });
});
</script>
@endpush
