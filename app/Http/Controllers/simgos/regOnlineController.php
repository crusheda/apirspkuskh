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

class regOnlineController extends Controller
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
                ->leftJoin('master.dokter as dr','dr.ID','=','tp.DOKTER')
                ->leftJoin('master.ruangan AS ru','ru.ID','=','ar.RUANGAN')
                ->select('ar.NOMOR', 'ru.DESKRIPSI AS NAMAPOLI', 'pp.NORM', 'pp.TANGGAL AS TGLDAFTAR',
                    DB::raw('master.getNamaLengkap(pp.NORM) AS NAMAPASIEN'),
                    DB::raw('master.getNamaLengkapPegawai(dr.NIP) AS NAMADOKTER')
                )
                ->when(!empty($POLI), function ($query) use ($POLI) {
                    $query->where('ar.RUANGAN', $POLI);
                })
                ->where('ar.TANGGAL', $TGL)
                // ->where('ar.STATUS', true) // BELUM DILAYANI
                ->whereIn('ar.STATUS',['1','2']) // BELUM DAN SUDAH DILAYANI
                ->orderBy('ar.NOMOR','ASC')
                ->get();

        return response()->json($show, 200);
    }

    function getAntrianPoliDipanggil($POLI, $TGL)
    {
        $show = DB::table('regonline.antrian_poli as ap')
                ->leftJoin('regonline.reservasi as rs', function($join) {
                    $join->on('rs.ID','=','ap.REF')
                        ->where('rs.STATUS', true);
                })
                ->leftJoin('penjamin_rs.dpjp as pr','pr.DPJP_PENJAMIN','=','rs.DOKTER')
                ->leftJoin('master.dokter as md','md.ID','=','pr.DPJP_RS')
                ->leftJoin('master.ruangan AS ru','ru.ID','=','rs.POLI')
                ->select('rs.*','ap.NOMOR', 'ru.DESKRIPSI',
                    DB::raw('master.getNamaLengkap(rs.NORM) AS NAMAPASIEN'),
                    DB::raw('master.getNamaLengkapPegawai(md.NIP) AS NAMADOKTER')
                )
                ->when(!empty($POLI), function ($query) use ($POLI) {
                    $query->where('ap.POLI', $POLI);
                })
                ->where('ap.TANGGAL', $TGL)
                ->where('ap.STATUS', true)
                ->get();

        return response()->json($show, 200);
    }

    function getAntrianPoliSelesaiDilayani($POLI, $TGL)
    {
        $show = DB::table('regonline.antrian_poli as ap')
                ->leftJoin('regonline.reservasi as rs', function($join) {
                    $join->on('rs.ID','=','ap.REF')
                        ->where('rs.STATUS', true);
                })
                ->leftJoin('penjamin_rs.dpjp as pr','pr.DPJP_PENJAMIN','=','rs.DOKTER')
                ->leftJoin('master.dokter as md','md.ID','=','pr.DPJP_RS')
                ->leftJoin('master.ruangan AS ru','ru.ID','=','rs.POLI')
                ->select('rs.*','ap.NOMOR', 'ru.DESKRIPSI',
                    DB::raw('master.getNamaLengkap(rs.NORM) AS NAMAPASIEN'),
                    DB::raw('master.getNamaLengkapPegawai(md.NIP) AS NAMADOKTER')
                )
                ->when(!empty($POLI), function ($query) use ($POLI) {
                    $query->where('ap.POLI', $POLI);
                })
                ->where('ap.TANGGAL', $TGL)
                ->where('ap.STATUS', true)
                ->get();

        return response()->json($show, 200);
    }
}
