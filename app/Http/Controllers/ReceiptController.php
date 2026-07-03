<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Receipt;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
{
    public function show($id)
    {
        $receipt = Receipt::findOrFail($id);
        return view('receipts.print', compact('receipt'));
    }

    public function downloadPdf($id)
    {
        $receipt = Receipt::findOrFail($id);

        $pdf = Pdf::loadView('receipts.print', compact('receipt'))
                  ->setPaper('A4', 'portrait');

        return $pdf->download('Tanda_Terima_' . $receipt->nomor . '.pdf');
    }
}