@extends('layouts.master')

@section('content')

    @php
        $edit = isset($agen?->IDPerson);
        $mutasi = isset($mutasi);
    @endphp

    <div class="main-panel">
        <div class="content-wrapper pb-0">
            <div class="row">
                <div class="col-md-12 stretch-card grid-margin">
                    <div class="card">
                        <div class="card-body">

                            {{-- PILIH JAMAAH --}}
                            @if (!$edit && !$mutasi)
                                <div class="mb-4">
                                    <form id="form-SelectJamaah" action="{{ url('admin/Agen/addfromjamaah') }}" method="get">
                                        <select class="form-control select2" name="id" id="SelectJamaah">
                                            <option value="">Pilih Jamaah</option>
                                            @foreach ($jamaah as $row)
                                                <option value="{{ base64_encode($row->IDPerson) }}">
                                                    {{ $row->NamaJamaah }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </div>
                            @endif

                            <form id="form-default" method="post" enctype="multipart/form-data">
                                @csrf

                                <div class="d-flex justify-content-between flex-wrap">

                                    <div class="form-group col-md-6">
                                        <label>Nama Lengkap</label>
                                        <input type="text" name="NamaJamaah" class="form-control" required
                                            value="{{ old('NamaJamaah', $agen->NamaJamaah ?? '') }}"
                                            placeholder="Masukkan Nama Lengkap">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>NIK</label>
                                        <input type="text" name="NIK" class="form-control"
                                            value="{{ old('NIK', $agen->NIK ?? '') }}" placeholder="Masukkan NIK">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>No Passport</label>
                                        <input type="text" name="NoPasspor" class="form-control"
                                            value="{{ old('NoPasspor', $agen->NoPasspor ?? '') }}"
                                            placeholder="Masukkan No Passport">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Jenis Kelamin</label>
                                        <select name="JenisKelamin" class="form-control select2">
                                            <option value="">Pilih</option>
                                            <option value="L" @selected(($agen->JenisKelamin ?? '') === 'L')>Laki-laki</option>
                                            <option value="P" @selected(($agen->JenisKelamin ?? '') === 'P')>Perempuan</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>No HP</label>
                                        <input type="text" name="NoHP" class="form-control" required
                                            value="{{ old('NoHP', $agen->NoHP ?? '') }}" placeholder="Masukkan No HP">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Email</label>
                                        <input type="text" name="Email" class="form-control"
                                            value="{{ old('Email', $agen->Email ?? '') }}" placeholder="Masukkan Email">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Tempat Lahir</label>
                                        <input type="text" name="TempatLahir" class="form-control"
                                            value="{{ old('TempatLahir', $agen->TempatLahir ?? '') }}">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Tanggal Lahir</label>
                                        <input type="text" name="TanggalLahir" class="form-control datepicker"
                                            value="{{ old('TanggalLahir', isset($agen->TanggalLahir) ? datetime_to_date($agen->TanggalLahir) : '') }}">
                                    </div>

                                    {{-- FOTO PROFIL --}}
                                    <div class="form-group col-md-6">
                                        <label>
                                            Foto Profile
                                            @if (!empty($agen->FotoProfil))
                                                <a href="{{ asset('assets/foto-profil/' . $agen->FotoProfil) }}"
                                                    target="_blank">
                                                    | Lihat Foto
                                                </a>
                                            @endif
                                        </label>

                                        <input type="file" name="FotoProfil" class="file-upload-default"
                                            accept=".jpg,.jpeg,.png">

                                        <div class="input-group">
                                            <input type="text" class="form-control file-upload-info" disabled
                                                placeholder="Upload Foto (jpg/png maks 2MB)">
                                            <span class="input-group-append">
                                                <button type="button" class="file-upload-browse btn btn-primary">
                                                    Pilih File
                                                </button>
                                            </span>
                                        </div>
                                    </div>

                                    {{-- DOKUMEN MOU --}}
                                    <div class="form-group col-md-6">
                                        <label>
                                            Dokumen MoU
                                            @if (!empty($agen->DokMoU))
                                                <a href="{{ asset('assets/dokumen-mou/' . $agen->DokMoU) }}"
                                                    target="_blank">
                                                    | Lihat Dokumen
                                                </a>
                                            @endif
                                        </label>

                                        <input type="file" name="DokMoU" class="file-upload-default" accept=".pdf">

                                        <div class="input-group">
                                            <input type="text" class="form-control file-upload-info" disabled
                                                placeholder="Upload MoU (PDF maks 2MB)">
                                            <span class="input-group-append">
                                                <button type="button" class="file-upload-browse btn btn-primary">
                                                    Pilih File
                                                </button>
                                            </span>
                                        </div>
                                    </div>

                                    {{-- PASSWORD --}}
                                    @if (!$mutasi)
                                        <div class="form-group col-md-6">
                                            <label>{{ $edit ? 'Ubah' : '' }} Password</label>
                                            <input type="password" name="Password" class="form-control"
                                                autocomplete="new-password" {{ $edit ? '' : 'required' }}>
                                        </div>
                                    @endif

                                </div>

                                <div class="text-right">
                                    <input type="hidden" name="id" value="{{ $agen->IDPerson ?? '' }}">
                                    <input type="hidden" name="old_FotoProfil" value="{{ $agen->FotoProfil ?? '' }}">
                                    <input type="hidden" name="old_DokMoU" value="{{ $agen->DokMoU ?? '' }}">
                                    <input type="hidden" name="mutasi" value="{{ $mutasi ?? '' }}">

                                    <button type="button" onclick="history.back()" class="btn btn-outline-primary mr-2">
                                        Batal
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        Simpan
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            let doc_index = 0;
            const isEdit = "{{ $edit }}"
            if (isEdit == false) {
                setprov()
            }
            $("#form-default").submit(function(e) {
                e.preventDefault()
                const formData = new FormData($("#form-default")[0]);
                $.ajax({
                    url: `${baseURL}admin/Agen/simpan`,
                    type: 'POST',
                    enctype: 'multipart/form-data',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    processData: false,
                    contentType: false,
                    data: formData,
                    success: function(res) {
                        res = JSON.parse(res)
                        if (res.status) {
                            window.location.href = res.redirect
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

            function setprov() {
                $("#IDProv").empty()
                $("#IDProv").append(`<option value="">Pilih Provinsi</option>`)
                $("#IDProv").val("").trigger('change')
                $.ajax({
                    url: `${baseURL}admin/Lokasi/getprov`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        res = JSON.parse(res)
                        res.data.forEach(el => {
                            let option = `<option value="${el.IDProv}">${el.NamaProv}</option>`;
                            $("#IDProv").append(option)
                        });
                    },
                    error: function(xhr, status, error) {
                        toast('error', 'Sistem Error')
                    }
                });
            }
            $("#IDProv").on('change', function() {
                setkab($(this).val());
                $("#IDKec").empty()
                $("#IDDesa").empty()
                $("#IDKec").append(`<option value="">Pilih Kecamatan</option>`)
                $("#IDDesa").append(`<option value="">Pilih Desa</option>`)
            })
            $("#IDKab").on('change', function() {

                setkec($("#IDProv").val(), $(this).val());
                $("#IDDesa").empty()
                $("#IDDesa").append(`<option value="">Pilih Desa</option>`)
            })
            $("#IDKec").on('change', function() {
                setdesa($("#IDProv").val(), $("#IDKab").val(), $(this).val());
            })

            $("#LevelWilayah").on('change', function() {
                setprov();
                $("#select-prov").show();
                let val = $(this).val();

                if (val === '') {
                    $("#select-prov, #select-kab, #select-kec, #select-des").hide();
                } else {
                    $("#select-kab, #select-kec, #select-des").hide();

                    if (val !== 'Provinsi') {
                        $("#select-kab").show();
                        if (val !== 'Kabupaten') {
                            $("#select-kec").show();
                            if (val !== 'Kecamatan') {
                                $("#select-des").show();
                            }
                        }
                    }
                }
            });


            function setkab(prov) {
                $("#IDKab").empty()
                $("#IDKab").append(`<option value="">Pilih Kabupaten</option>`)
                $.ajax({
                    url: `${baseURL}admin/Lokasi/getkab/${prov}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        res = JSON.parse(res)
                        res.data.forEach(el => {
                            let option = `<option value="${el.IDKab}">${el.NamaKab}</option>`;
                            $("#IDKab").append(option)
                        });
                    },
                    error: function(xhr, status, error) {
                        toast('error', 'Sistem Error')
                    }
                });

            }

            function setkec(prov, kab) {
                $("#IDKec").empty()
                $("#IDKec").append(`<option value="">Pilih Kecamatan</option>`)
                $.ajax({
                    url: `${baseURL}admin/Lokasi/getkec/${prov}/${kab}`,
                    type: 'GET',
                    success: function(res) {
                        res = JSON.parse(res)
                        res.data.forEach(el => {
                            let option = `<option value="${el.IDKec}">${el.NamaKec}</option>`;
                            $("#IDKec").append(option)
                        });
                    },
                    error: function(xhr, status, error) {
                        toast('error', 'Sistem Error')
                    }
                });

            }

            function setdesa(prov, kab, kec) {
                $("#IDDesa").empty()
                $("#IDDesa").append(`<option value="">Pilih Desa</option>`)
                $.ajax({
                    url: `${baseURL}admin/Lokasi/getdesa/${prov}/${kab}/${kec}`,
                    type: 'GET',
                    success: function(res) {
                        res = JSON.parse(res)
                        res.data.forEach(el => {
                            let option = `<option value="${el.IDDesa}">${el.NamaDesa}</option>`;
                            $("#IDDesa").append(option)
                        });
                    },
                    error: function(xhr, status, error) {
                        toast('error', 'Sistem Error')
                    }
                });

            }

            $("#SelectJamaah").on('change', function() {
                let val = $(this).val()
                $("#form-SelectJamaah").submit()
            })

        })
    </script>
@endpush
