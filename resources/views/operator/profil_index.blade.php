@extends('layouts.app_niceadmin')

@push('styles')
    <style>
        .education-history-table {
            --label-column-width: 250px;
        }

        @media (min-width: 768px) {
            .education-history-table {
                --label-column-width: 150px;
            }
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
                margin-bottom: 1.5rem;
                text-align: center;
            }

            .profile-print-biodata {
                order: 1;
            }

            .profile-print-photo img {
                display: inline-block;
                margin-right: auto;
                margin-left: auto;
            }

            .profile-print-biodata p {
                text-align: justify;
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
            max-width: 180px !important;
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
            <h5 class="card-header">Profil</h5>
            <div class="card-body pt-3">
                <h5 class="mb-4"><b>Profil Kepala BPTD Kelas II Lampung</b></h5>
                <div class="row gx-4 align-items-start profile-print-row">
                    <div class="col-12 col-sm-auto profile-print-photo">
                        <img src="{{ asset('niceadmin/assets/img/profil.jpg') }}" alt="Foto Profil Kepala BPTD Kelas II Lampung" class="img-fluid img-thumbnail" style="max-width: 240px;">
                    </div>
                    <div class="col-12 col-sm profile-print-biodata">
                        <h5 class="mb-3 pt-4"><b>Biodata</b></h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm" style="--label-column-width: 250px;">
                                <colgroup>
                                    <col style="width: var(--label-column-width);">
                                    <col style="width: 20px;">
                                </colgroup>
                                <tbody>
                                    <tr>
                                        <td>NAMA LENGKAP</td>
                                        <td>:</td>
                                        <td>JONTER SITOHANG, S. Sos., M.T.</td>
                                    </tr>
                                    <tr>
                                        <td>NIP</td>
                                        <td>:</td>
                                        <td>19711214 199803 1 001</td>
                                    </tr>
                                    <tr>
                                        <td>GOLONGAN</td>
                                        <td>:</td>
                                        <td>Pembina Tingkat I (IV/b)</td>
                                    </tr>
                                    <tr>
                                        <td>TEMPAT/TANGGAL LAHIR</td>
                                        <td>:</td>
                                        <td>Samosir, 14 Desember 1971</td>
                                    </tr>
                                    <tr>
                                        <td>INSTANSI</td>
                                        <td>:</td>
                                        <td>Kementerian Perhubungan, Direktorat Perhubungan Darat</td>
                                    </tr>
                                    <tr>
                                        <td>JABATAN</td>
                                        <td>:</td>
                                        <td>Kepala Balai Pengelola Transportasi Darat Kelas II Lampung</td>
                                    </tr>
                                    <tr>
                                        <td>ALAMAT KANTOR</td>
                                        <td>:</td>
                                        <td>Komplek Terminal Tipe A, Jl. ZA. Pagar Alam, Rajabasa, Kota Bandar Lampung, Lampung</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4 mb-3"><b>Riwayat Pendidikan</b></h5>
                <div class="table-responsive">
                    <table class="table table-striped table-sm education-history-table">
                        <colgroup>
                            <col style="width: var(--label-column-width);">
                            <col style="width: 20px;">
                        </colgroup>
                        <tbody>
                            <tr>
                                <td>Tahun 1990</td>
                                <td>:</td>
                                <td>SMA Negeri 62 Jakarta</td>
                            </tr>
                            <tr>
                                <td>Tahun 1993</td>
                                <td>:</td>
                                <td>D-3 ALLAJR (STTD) - Transportasi Darat</td>
                            </tr>
                            <tr>
                                <td>Tahun 1997</td>
                                <td>:</td>
                                <td>S-1 STIAN - LAN - Administrasi Niaga</td>
                            </tr>
                            <tr>
                                <td>Tahun 2008</td>
                                <td>:</td>
                                <td>S-2 UGM - Magister Sistem Teknik Transportasi (MSTT)</td>
                            </tr>
                            <tr>
                                <td>Tahun 2008</td>
                                <td>:</td>
                                <td>S-2 Lund University -<i> Traffic Safety Science</i></td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <h5 class="mt-4 mb-3"><b>Riwayat Pekerjaan</b></h5>
                <div class="table-responsive">
                    <table class="table table-striped table-sm" style="--label-column-width: 300px;">
                        <colgroup>
                            <col style="width: var(--label-column-width);">
                            <col style="width: 20px;">
                        </colgroup>
                        <tbody>
                            <tr>
                                <td>25 Juli 2016 s.d 19 Juli 2016</td>
                                <td>:</td>
                                <td>Kepala Subbag Program | Sekretariat Jenderal | Ditjen Perhubungan Darat</td>
                            </tr>
                            <tr>
                                <td>13 Oktober 2015 s.d 24 Juli 2016</td>
                                <td>:</td>
                                <td>Kasi Angkutan dan Teknis Sarana | BLLAJSDP Jambi | Ditjen Perhubungan Darat</td>
                            </tr>
                            <tr>
                                <td>29 April 2014 s.d 12 Oktober 2015</td>
                                <td>:</td>
                                <td>Kasi Awak Angkutan Umum | Direktorat Keselamatan Transportasi Darat | Ditjen Perhubungan Darat</td>
                            </tr>
                            <tr>
                                <td>01 Oktober 2012 s.d 28 April 2014</td>
                                <td>:</td>
                                <td>Kasi Pengembangan Keselamatan | Direktorat Keselamatan Transportasi Darat | Ditjen Perhubungan Darat</td>
                            </tr>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
