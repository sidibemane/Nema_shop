<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function download(Order $order)
    {
        $order->load('items.product');
        
        $pdf = Pdf::loadView('invoices.invoice', compact('order'));
        
        return $pdf->download('Facture-' . $order->order_number . '.pdf');
    }

    public function view(Order $order)
    {
        $order->load('items.product');
        
        $pdf = Pdf::loadView('invoices.invoice', compact('order'));
        
        return $pdf->stream('Facture-' . $order->order_number . '.pdf');
    }
}