<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function products()
    {
        $pdf = Pdf::loadView('admin.reports.products', [
            'products' => Product::orderBy('category')->orderBy('name')->get(),
            'profile' => CompanyProfile::first(),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-produk-'.now()->format('Ymd').'.pdf');
    }
}
