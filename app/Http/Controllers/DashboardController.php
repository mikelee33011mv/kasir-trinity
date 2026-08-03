<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Menu;
use App\Models\Categories;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index() {
        $laporan = DB::table('transaksis')->where('status_pembayaran', 'paid')
        ->whereDate('transaksis.created_at', today())
        ->selectRaw('
        SUM(transaksis.total) as total_pendapatan,
        COUNT(*) as total_transaksi
        ')
        ->first();

        $item = DB::table('detail_transaksis')
        ->join('transaksis', 'transaksis.id', '=', 'detail_transaksis.id_transaksi')
        ->whereDate('transaksis.created_at', today())
        ->where('transaksis.status_pembayaran', 'paid')
        ->sum('detail_transaksis.qty');

        $menu = Menu::count();
        $k = Categories::count();

        // chart
        $names = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];

        $transaksis = DB::table('transaksis')
        ->where('created_at', '>=', Carbon::now()->subDays(7))
        ->selectRaw('DAYNAME(created_at) as tanggal, COUNT(*) as total')
        ->groupByRaw('DAYNAME(created_at)')
        ->pluck('total', 'tanggal')
        ->mapWithKeys(function ($item, $key) use ($names) {
            return [$names[$key] => $item];
        });

        $labels = $transaksis->keys();
        $values = $transaksis->values();

        // table reports
        $table = Transaksi::whereDate('created_at', today())->where('status_pembayaran', 'paid')
        ->get();

        return view('admin.dashboard', compact('laporan', 'menu', 'k', 'labels', 'values', 'table', 'item'));
    }

    
}
