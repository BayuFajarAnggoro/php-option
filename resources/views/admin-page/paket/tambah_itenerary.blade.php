@extends('layouts.master')

@section('content')
    <div class="main-panel">
        <div class="content-wrapper pb-0">
            <div class="row">
                <div class="col-md-12 stretch-card grid-margin">
                    <div class="card">

                        <div class="card-header">
                            <label>Nama Paket:</label>
                            <h5>{{ $paket->NamaPaket }}</h5>
                        </div>

                        <form id="form-default" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">
                                <div class="row">

                                    <div class="col-6">
                                        <div class="form-input">
                                            <label>Hari Ke</label>
                                            <select id="HariKe" name="HariKe" class="form-control">
                                                <option data-tanggal="" value="">
                                                    Pilih Hari
                                                </option>
                                                @foreach ($datahari as $val)
                                                    <option value="{{ $val['harike'] }}"
                                                        data-tanggal="{{ $val['tanggal'] }}">
                                                        Hari Ke {{ $val['harike'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-input">
                                            <label>Tanggal</label>
                                            <input id="Tanggal" name="Tanggal" class="form-control" value=""
                                                readonly />
                                        </div>
                                    </div>

                                    <div class="col-12 mt-3">
                                        <table class="table w-100" id="table-itenerary">
                                            <thead class="bg-lightgray">
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Jam Awal</th>
                                                    <th>Jam Akhir</th>
                                                    <th>Agenda</th>
                                                    <th>Lokasi</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>
                                                    <td class="text-center">
                                                        <span class="no">1</span>
                                                    </td>

                                                    <td>
                                                        <input type="time" name="TglMulai[]" class="form-control"
                                                            required />
                                                    </td>

                                                    <td>
                                                        <input type="time" name="TglSelesai[]" class="form-control"
                                                            required />
                                                    </td>

                                                    <td>
                                                        <input type="text" name="Agenda[]" class="form-control"
                                                            placeholder="Masukkan agenda kegiatan" required />
                                                    </td>

                                                    <td>
                                                        <input type="text" name="Lokasi[]" class="form-control"
                                                            placeholder="Masukkan lokasi kegiatan" required />
                                                    </td>

                                                    <td style="width: 10%;">
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            onclick="removeRow(this)">
                                                            <i class="fa fa-times"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <button type="button" class="btn btn-primary w-100 mt-2 btn-sm" onclick="addRow()">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>

                                    <div class="col-12 mt-3 text-right">
                                        <a href="javascript:history.back()" class="btn btn-secondary">
                                            Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            Simpan
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
