<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\Categories;
use App\Models\Menu;
use App\Models\User;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanController extends Controller
{
    public function view() {
        $transaksis = DB::table('transaksis')->join('detail_transaksis', 'transaksis.id', '=', 'detail_transaksis.id_transaksi')
        ->select(
            'transaksis.id',
            'transaksis.kode_transaksi',
            'transaksis.total',
            'transaksis.metode_bayar',
            'transaksis.created_at',
            DB::raw('SUM(detail_transaksis.qty) as jumlah_item')
        )
        ->where('transaksis.id_user', Auth::user()->id)
        ->whereDate('transaksis.created_at', today())
        ->where('status_pembayaran', 'paid')
        ->groupBy(
            'transaksis.id',
            'transaksis.total',
            'transaksis.kode_transaksi',
            'transaksis.metode_bayar',
            'transaksis.created_at',
        )->get();
        return (view('kasir.laporan_kasir', compact('transaksis')));
    }

    public function detail($id) {
        $detail = DB::table('detail_transaksis')
        ->join('menus', 'menus.id', '=', 'detail_transaksis.id_menu')
        ->select(
            'menus.nama',
            'menus.harga',
            'detail_transaksis.qty',
            DB::raw('(menus.harga * detail_transaksis.qty) as subtotal')
        )
        ->where('detail_transaksis.id_transaksi', $id)
        ->get();

        $transaksi = DB::table('transaksis')
        ->where('id', $id)
        ->first();

        return response()->json([
            'detail' => $detail,
            'transaksi' => $transaksi
        ]);
    }

    public function index(Request $request) {

    $from = $request->date_from;
    $to = $request->date_to;
    $cashier = $request->kasir;

    $query = Transaksi::query();

    if($from && $to) {
        $query->whereBetween('created_at', [
            Carbon::parse($from)->startOfDay(),
            Carbon::parse($to)->endOfDay(),
        ]);
    } elseif($from) {
        $query->where('created_at', '>=',Carbon::parse($from)->startOfDay())->where('status_pembayaran', 'paid');
    } elseif($to){
        $query->where('created_at', '<=', Carbon::parse($to)->endOfDay())->where('status_pembayaran', 'paid');
    } else {
        $query->whereDate('created_at', today())->where('status_pembayaran', 'paid');
    }

    if($cashier) {
        $query->where('id_user', $cashier);
    }

    $data = $query->latest()->get();

    $cashiers = User::where('role', 'kasir')->get();
        return view('admin.laporan', compact('cashiers', 'to', 'from', 'cashier', 'data'));
    }

    public function export(Request $request)
    {
        $transaksi = $this->getFilteredTransaksi($request)
        ->with([
            'user',
            'detailTransaksi.menu'
        ])
        ->latest()
        ->get();

        $totalCash = $this->getFilteredTransaksi($request)
        ->where('metode_bayar', 'cash')
        ->where('status_pembayaran', 'paid')
        ->sum('total');

        $totalQris = $this->getFilteredTransaksi($request)
        ->where('metode_bayar', 'qris')
        ->where('status_pembayaran', 'paid')
        ->sum('total');

        $totalTransfer = $this->getFilteredTransaksi($request)
        ->where('metode_bayar', 'transfer')
        ->where('status_pembayaran', 'paid')
        ->sum('total');

        $totalPendapatan = $this->getFilteredTransaksi($request)
        ->where('status_pembayaran', 'paid')
        ->sum('total');

        $totalItemTerjual = DetailTransaksi::whereIn(
            'id_transaksi',
            $this->getFilteredTransaksi($request)->pluck('id')
        )->whereHas('transaksi', function ($q) {
            $q->where('status_pembayaran', 'paid');
        })->sum('qty');


        $menuTerjual = DetailTransaksi::join(
            'menus',
            'detail_transaksis.id_menu',
            '=',
            'menus.id'
        )
        ->whereIn(
            'detail_transaksis.id_transaksi',
            $this->getFilteredTransaksi($request)->pluck('id')
        )
        ->selectRaw('
            menus.nama,
            SUM(detail_transaksis.qty) as total_qty,
            SUM(detail_transaksis.subtotal) as total_pendapatan
        ')
        ->groupBy('menus.id', 'menus.nama')
        ->orderByDesc('total_qty')
        ->get();


        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();
// judul laporan
        $sheet->mergeCells('A1:J1');
        $sheet->setCellValue('A1', 'Laporan Transaksi Warkop Trinity');

        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

// ringkasan
       $sheet->mergeCells('A3:B3');
        $sheet->setCellValue('A3', 'RINGKASAN');
        $sheet->setCellValue('A4', 'Total Cash');
        $sheet->setCellValue('B4', $totalCash);
        $sheet->setCellValue('A5', 'Total QRIS');
        $sheet->setCellValue('B5', $totalQris);
        $sheet->setCellValue('A6', 'Total Transfer');
        $sheet->setCellValue('B6', $totalTransfer);
        $sheet->setCellValue('A7', 'Total Item');
        $sheet->setCellValue('B7', $totalItemTerjual);
        $sheet->setCellValue('A8', 'Total Pendapatan');
        $sheet->setCellValue('B8', $totalPendapatan);
        $sheet->getStyle('A3:B8')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(14);

// detail transaksi

        $sheet->mergeCells('A11:E11');
        $sheet->setCellValue('A11', 'DETAIL TRANSAKSI');
        $sheet->getStyle('A11:E11')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E7E6E6'
                ]
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ]
        ]);

// header table detail transaksi
        $sheet->setCellValue('A12', 'Tanggal');
        $sheet->setCellValue('B12', 'Kasir');
        $sheet->setCellValue('C12', 'Metode');
        $sheet->setCellValue('D12', 'Item');
        $sheet->setCellValue('E12', 'Total');

        $sheet->getStyle('A12:E12')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'D9D9D9'
                ]
            ]
        ]);

        $row = 13;
        foreach ($transaksi as $trx) {
            $items = [];
            foreach ($trx->detailTransaksi as $detail) {
                $items[] = $detail->menu->nama . ' x' . $detail->qty;
            }
            $sheet->setCellValue('A'.$row, $trx->created_at->format('d-m-Y H:i'));
            $sheet->setCellValue('B'.$row, $trx->user->username);
            $sheet->setCellValue('C'.$row, $trx->metode_bayar);
            $sheet->setCellValue('D'.$row, implode(', ', $items));
            $sheet->setCellValue('E'.$row, $trx->total);

            $row++;
        }

        $lastRowTransaksi = $row - 1;
// end detail transaksi

// menu terjual
        $sheet->mergeCells('H11:J11');
        $sheet->setCellValue('H11', 'MENU TERJUAL');
        $sheet->getStyle('H11:J11')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E7E6E6'
                ]
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ]
        ]);
// header
        $sheet->setCellValue('H12', 'Menu');
        $sheet->setCellValue('I12', 'Qty');
        $sheet->setCellValue('J12', 'Pendapatan');

        $sheet->getStyle('H12:J12')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'D9D9D9'
                ]
            ]
        ]);
// fill data menu terjual
        $rowMenu = 13;

        foreach ($menuTerjual as $menu) {

            $sheet->setCellValue('H'.$rowMenu, $menu->nama);
            $sheet->setCellValue('I'.$rowMenu, $menu->total_qty);
            $sheet->setCellValue('J'.$rowMenu, $menu->total_pendapatan);

            $rowMenu++;
        }

        $lastRowMenu = $rowMenu - 1;

        // border untuk seluruh data
        $sheet->getStyle("A12:E{$lastRowTransaksi}")
            ->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ]
                ]
            ]);

        $sheet->getStyle("H12:J{$lastRowMenu}")
            ->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ]
                ]
            ]);

// format rupiah 
        $sheet->getStyle("E13:E{$lastRowTransaksi}")
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $sheet->getStyle("J13:J{$lastRowMenu}")
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $sheet->getStyle("B4:B8")
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

// auto fit
        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // $sheet->freezePane('A13');

        $writer = new Xlsx($spreadsheet);

        $filename = storage_path('app/laporan.xlsx');

        $writer->save($filename);

        return response()->download($filename)->deleteFileAfterSend(true);
    }

    private function getFilteredTransaksi(Request $request) {
        $from = $request->date_from;
        $to = $request->date_to;
        $cashier = $request->kasir;

        $query = Transaksi::query();

        if ($from && $to) {
            $query->whereBetween('created_at', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('created_at', '>=', Carbon::parse($from)->startOfDay());
        } elseif ($to) {
            $query->where('created_at', '<=', Carbon::parse($to)->endOfDay());
        } else {
            $query->whereDate('created_at', today());
        }

        if ($cashier) {
            $query->where('id_user', $cashier);
        }

        return $query;
    }
}
