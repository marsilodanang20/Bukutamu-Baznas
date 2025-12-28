<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use PDF;

class TransController extends Controller
{
    public function getAllTransaction(){
        $transaction = Transaction::all();
        return view('buku-tamu',compact('transaction'));
    }

    public function downloadPDFTransaction() {
        $transaction = Transaction::all();
        $pdf = PDF::loadView('buku-tamu',compact('transaction'));
        return $pdf->stream('buku-tamu.pdf');
    }

}
