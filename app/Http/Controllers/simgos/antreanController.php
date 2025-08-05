<?php

namespace App\Http\Controllers\simgos;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use App\Models\regonline\antrian_poli;
use App\Models\regonline\noantrian_poli;
use App\Models\regonline\reservasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Auth, Storage;

class antreanController extends Controller
{
    function getAntrianPoliBelumDilayani($POLI, $TGL)
    {
        // $show = DB::table('regonline.antrian_poli as ap')
        //         ->leftJoin('regonline.reservasi as rs', function($join) {
        //             $join->on('rs.ID','=','ap.REF')
        //                 ->where('rs.STATUS', true);
        //         })
        //         ->leftJoin('penjamin_rs.dpjp as pr','pr.DPJP_PENJAMIN','=','rs.DOKTER')
        //         ->leftJoin('master.dokter as md','md.ID','=','pr.DPJP_RS')
        //         ->leftJoin('master.ruangan AS ru','ru.ID','=','rs.POLI')
        //         ->select('rs.*','ap.NOMOR', 'ru.DESKRIPSI',
        //             DB::raw('master.getNamaLengkap(rs.NORM) AS NAMAPASIEN'),
        //             DB::raw('master.getNamaLengkapPegawai(md.NIP) AS NAMADOKTER')
        //         )
        //         ->when(!empty($POLI), function ($query) use ($POLI) {
        //             $query->where('ap.POLI', $POLI);
        //         })
        //         ->where('ap.TANGGAL', $TGL)
        //         ->where('ap.STATUS', true)
        //         ->get();

        $show = DB::table('pendaftaran.antrian_ruangan as ar')
                ->leftJoin('pendaftaran.pendaftaran as pp','pp.NOMOR','=','ar.REF')
                ->leftJoin('pendaftaran.tujuan_pasien as tp','tp.NOPEN','=','ar.REF')
                // ->leftJoin('pendaftaran.panggilan_antrian_ruangan as par','par.ANTRIAN_RUANGAN','=','ar.ID')
                ->leftJoin('pendaftaran.panggilan_antrian_ruangan as par', function($join) {
                    $join->on('par.ANTRIAN_RUANGAN','=','ar.ID')
                        ->where('par.STATUS', '!=', 0)
                        ->where('par.STATUS', '!=', 2);
                })
                ->leftJoin('master.dokter as dr','dr.ID','=','tp.DOKTER')
                ->leftJoin('master.ruangan AS ru','ru.ID','=','ar.RUANGAN')
                ->select('ar.NOMOR', 'ru.DESKRIPSI AS NAMAPOLI', 'pp.NORM', 'pp.TANGGAL AS TGLDAFTAR',
                    'ar.STATUS AS STATUS_TERIMA', 'par.STATUS AS STATUS_PANGGILAN',
                    DB::raw('master.getNamaLengkap(pp.NORM) AS NAMAPASIEN'),
                    DB::raw('master.getNamaLengkapPegawai(dr.NIP) AS NAMADOKTER')
                )
                ->when(!empty($POLI), function ($query) use ($POLI) {
                    $query->where('ar.RUANGAN', $POLI);
                })
                ->where('ar.JENIS', '1')
                ->where('ar.TANGGAL', $TGL)
                ->where('ar.STATUS', true) // BELUM DITERIMA DIRUANGAN
                ->orderBy('ar.NOMOR','ASC')
                ->get();

        // STATUS_TERIMA
        // 0 = BATAL TERIMA
        // 1 = BELUM DITERIMA / MENU PENGUNJUNG
        // 2 = TELAH DITERIMA / MENU KUNJUNGAN PASIEN

        // STATUS_PANGGILAN (Tabel panggilan_antrian_ruangan)
        // null = BELUM DIPANGGIL
        // 0 = BATAL KUNJUNGAN / BATAL PANGGIL
        // 1 = SUDAH DIPANGGIL
        // 2 = PELAYANAN SELESAI

        // CATATAN
        // - ketika baru saja di daftar, pasien belum muncul di tabel panggilan_antrian_ruangan tapi sudah muncul di tabel antrian_ruangan dengan STATUS = 1
        // - lalu ketika sudah klik panggil (Belum diterima ke ruangan) baru muncul di tabel panggilan_antrian_ruangan dengan STATUS = 1
        // - ketika sudah diterima di ruangan, STATUS di tabel panggilan_antrian_ruangan dan tabel antrian_ruangan berubah menjadi = 2
        // - ketika di menu kunjungan pasien diklik PANGGIL lagi, maka akan menGenerate baris baru lagi dengan ID_ANTRIAN_RUANGAN yang sama dan dengan STATUS = 1
        //   jadi sekarang ada 2 hanya ketika dipanggil lagi, jika pemanggilan hanya di satu menu saja (Pengunjung/Kunjungan Pasien) maka hanya generate 1 baris
        // - STATUS di tabel panggilan_antrian_ruangan akan berubah menjadi = 2 ketika kunjungan sudah DITERIMA DI RUANGAN / DIFINALKAN
        // - STATUS di tabel panggilan_antrian_ruangan akan berubah menjadi = 0 ketika kunjungan DIBATALKAN

        return response()->json($show, 200);
    }

    function getAntrianPoliDipanggil($POLI, $TGL)
    {
        $show = DB::table('pendaftaran.antrian_ruangan as ar')
                ->leftJoin('pendaftaran.pendaftaran as pp','pp.NOMOR','=','ar.REF')
                ->leftJoin('pendaftaran.tujuan_pasien as tp','tp.NOPEN','=','ar.REF')
                // ->leftJoin('pendaftaran.panggilan_antrian_ruangan as par','par.ANTRIAN_RUANGAN','=','ar.ID')
                ->join('pendaftaran.panggilan_antrian_ruangan as par', function($join) {
                    $join->on('par.ANTRIAN_RUANGAN','=','ar.ID')
                        ->where('par.STATUS', 1);
                })
                ->leftJoin('master.dokter as dr','dr.ID','=','tp.DOKTER')
                ->leftJoin('master.ruangan AS ru','ru.ID','=','ar.RUANGAN')
                ->select('ar.NOMOR', 'ru.DESKRIPSI AS NAMAPOLI', 'pp.NORM', 'pp.TANGGAL AS TGLDAFTAR',
                    'ar.STATUS AS STATUS_TERIMA', 'par.STATUS AS STATUS_PANGGILAN',
                    DB::raw('master.getNamaLengkap(pp.NORM) AS NAMAPASIEN'),
                    DB::raw('master.getNamaLengkapPegawai(dr.NIP) AS NAMADOKTER')
                )
                ->when(!empty($POLI), function ($query) use ($POLI) {
                    $query->where('ar.RUANGAN', $POLI);
                })
                ->where('ar.JENIS', '1')
                ->where('ar.TANGGAL', $TGL)
                ->whereIn('ar.STATUS',['1','2']) // BELUM DAN SUDAH DITERIMA DIRUANGAN
                ->orderBy('ar.NOMOR','ASC')
                ->get();

        return response()->json($show, 200);
    }

    function getAntrianPoliSelesaiDilayani($POLI, $TGL)
    {
        $show = DB::table('pendaftaran.antrian_ruangan as ar')
                ->leftJoin('pendaftaran.pendaftaran as pp','pp.NOMOR','=','ar.REF')
                ->leftJoin('pendaftaran.tujuan_pasien as tp','tp.NOPEN','=','ar.REF')
                // ->leftJoin('pendaftaran.panggilan_antrian_ruangan as par','par.ANTRIAN_RUANGAN','=','ar.ID')
                ->leftJoin('pendaftaran.panggilan_antrian_ruangan as par', function($join) {
                    $join->on('par.ANTRIAN_RUANGAN','=','ar.ID')
                        ->where('par.STATUS', 2);
                })
                ->leftJoin('master.dokter as dr','dr.ID','=','tp.DOKTER')
                ->leftJoin('master.ruangan AS ru','ru.ID','=','ar.RUANGAN')
                ->select('ar.NOMOR', 'ru.DESKRIPSI AS NAMAPOLI', 'pp.NORM', 'pp.TANGGAL AS TGLDAFTAR',
                    'ar.STATUS AS STATUS_TERIMA', 'par.STATUS AS STATUS_PANGGILAN',
                    DB::raw('master.getNamaLengkap(pp.NORM) AS NAMAPASIEN'),
                    DB::raw('master.getNamaLengkapPegawai(dr.NIP) AS NAMADOKTER')
                )
                ->when(!empty($POLI), function ($query) use ($POLI) {
                    $query->where('ar.RUANGAN', $POLI);
                })
                ->where('ar.JENIS', '1')
                ->where('ar.TANGGAL', $TGL)
                ->where('ar.STATUS', 2) // SUDAH DITERIMA DIRUANGAN
                ->whereNotNull('par.STATUS')
                ->orderBy('ar.NOMOR','ASC')
                ->get();

        return response()->json($show, 200);
    }
}
