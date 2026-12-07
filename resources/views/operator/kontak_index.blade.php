@extends('layouts.app_niceadmin')

@push('styles')
    <style>
        .profile-print-biodata p {
            text-align: justify;
        }

        @media (max-width: 991.98px) {
            .profile-print-row {
                --bs-gutter-x: 0;
                margin-right: 0;
                margin-left: 0;
                flex-direction: column;
            }

            .profile-print-photo,
            .profile-print-biodata {
                flex: 0 0 100%;
                width: 100%;
                max-width: 100%;
                padding-right: 0;
                padding-left: 0;
            }

            .profile-print-photo {
                order: 0;
            }

            .profile-print-biodata {
                order: 1;
            }

            .profile-print-photo img {
                display: block;
                width: 100% !important;
                padding: 0;
                border: 0;
                border-radius: 0;
            }

            .profile-print-biodata p {
                margin-right: 0 !important;
                margin-left: 0 !important;
            }
        }
    </style>
    <style media="print">
        @page {
            margin: 12mm;
        }

        body {
            display: block !important;
            min-height: 0 !important;
        }

        #header,
        #sidebar,
        #footer,
        .back-to-top {
            display: none !important;
        }

        #main {
            width: auto !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .profile-print-row {
            display: block !important;
            margin: 0 !important;
        }

        .profile-print-photo,
        .profile-print-biodata {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            flex: none !important;
        }

        .profile-print-photo {
            margin-bottom: 1rem !important;
        }

        .profile-print-photo img {
            max-width: 260px !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .card {
            border: 0 !important;
            box-shadow: none !important;
        }
    </style>
@endpush

@section('content')
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">BPTD Kelas II Lampung</h5>
            <div class="card-body pt-3">
                @if (request()->routeIs('kontak.public'))
                    <a class="btn btn-outline-primary mb-3" href="{{ url('/') }}">Kembali</a>
                @endif
                <h5 class="mb-4"><b>Tugas dan Fungsi BPTD Kelas II Lampung</b></h5>
                <div class="row gx-4 align-items-start profile-print-row">
                    <div class="col-12 col-sm-auto profile-print-photo">
                        <img src="{{ asset('niceadmin/assets/img/bptd.jpg') }}" alt="Foto BPTD Kelas II Lampung" class="img-fluid img-thumbnail" style="width: 500px; max-width: 100%;">
                    </div>
                    <div class="col-12 col-sm profile-print-biodata">
                        <h5 class="mb-3 pt-3"><b>Sekilas pandang BPTD Kelas II Lampung</b></h5>
                        <p class="mb-0">
                            Berdasarkan PM No.1 Tahun 2025, Balai Pengelola Transportasi Darat Kelas II Lampung mempunyai tugas melaksanakan pengelolaan terminal tipe A, terminal barang untuk umum, unit pelaksana penimbangan kendaraan bermotor, dan pelabuhan sungai, danau, penyeberangan, pengendalian dan pengawasan keselamatan sarana, prasarana, lalu lintas dan angkutan jalan, serta keselamatan dan keamanan pelayaran angkutan, sungai, danau, dan penyeberangan.
                        </p>&nbsp;
                        <p class="mb-0">
                            BPTD Kelas II Lampung mempunyai Satuan Pelayanan diantaranya Terminal Tipe A Rajabasa, Terminal Tipe A Betan Subing, UPPKB Way Urang, UPPKB Blambangan Umpu, UPPKB Simpang Pematang, Pelabuhan Wiralaga dan Pelabuhan Danau Lumbok.     
                        </p>&nbsp;
                        <p class="mb-0">
                            Struktur BPTD Kelas II Lampung saat ini memiliki 4 (empat) bidang, yaitu Sub Bagian Tata Usaha, Seksi Prasarana JSDP, Seksi Sarana JSDP dan Seksi LLJSDP WAS.
                        </p>
                    </div>
                </div>

                <h5 class="mt-4 mb-3"><b>Kontak</b></h5>
                <div class="table-responsive">
                    <table class="table table-striped table-sm" style="--label-column-width: 300px;">
                        <colgroup>
                            <col style="width: var(--label-column-width);">
                            <col style="width: 20px;">
                        </colgroup>
                        <tbody>
                            <tr>
                                <td>Alamat</td>
                                <td>:</td>
                                <td>Komplek Terminal Tipe A, Jl. ZA. Pagar Alam, Rajabasa, Kota Bandar Lampung, Lampung</td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td>:</td>
                                <td>bptdvi@kemenhub.go.id</td>
                            </tr>
                            <tr>
                                <td>Telepon</td>
                                <td>:</td>
                                <td>(0721) 5605219</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h5 class="mt-4 mb-3"><b>Sosial Media</b></h5>
                <div class="table-responsive">
                    <table class="table table-striped table-sm" style="--label-column-width: 300px;">
                        <colgroup>
                            <col style="width: var(--label-column-width);">
                            <col style="width: 20px;">
                        </colgroup>
                        <tbody>
                            <tr>
                                <td class="align-middle">Facebook</td>
                                <td class="align-middle">:</td>
                                <td class="align-middle">
                                    <a class="d-inline-flex align-items-center gap-2" href="https://www.facebook.com/bptdlampung/" target="_blank" rel="noopener noreferrer" aria-label="Kunjungi Facebook BPTD Lampung">
                                        <i class="fab fa-facebook-square" aria-hidden="true" style="font-size: 40px; color: #1877f2;"></i>
                                        <span>@bptdlampung</span>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="align-middle">Instagram</td>
                                <td class="align-middle">:</td>
                                <td class="align-middle">
                                    <a class="d-inline-flex align-items-center gap-2" href="https://www.instagram.com/bptdlampung/" target="_blank" rel="noopener noreferrer" aria-label="Kunjungi Instagram BPTD Lampung">
                                        <i class="fab fa-instagram-square" aria-hidden="true" style="font-size: 40px; color: #c13584;"></i>
                                        <span>@bptdlampung</span>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
