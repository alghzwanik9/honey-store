<?php

namespace App\Http\Controllers;

use App\Mail\InvoiceMail;
use App\Models\Order;
use App\Services\WhatsAppOrderFormatter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->with('items.product')->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order, WhatsAppOrderFormatter $whatsApp)
    {
        // specific user check
        if ((int) $order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('orders.show', [
            'order' => $order,
            'whatsappUrl' => $whatsApp->buildWhatsAppUrl($order),
        ]);
    }

    public function downloadInvoice(Order $order)
    {
        if ((int) $order->user_id !== auth()->id() && ! auth()->user()->is_admin) {
            abort(403);
        }

        $order->loadMissing(['user', 'items.product']);

        $data = $order->getInvoiceData();
        $pdf = Pdf::loadView('invoices.order', $data);

        return $pdf->download('invoice-'.$order->id.'.pdf');
    }

    public function emailInvoice(Order $order)
    {
        if ((int) $order->user_id !== auth()->id()) {
            abort(403);
        }

        try {
            Mail::to($order->user)->queue(new InvoiceMail($order));

            return back()->with('success', 'تم إرسال الفاتورة إلى بريدك الإلكتروني بنجاح (قد يستغرق بضع دقائق).');
        } catch (\Exception $e) {
            Log::error('Invoice email failed: '.$e->getMessage(), ['order_id' => $order->id]);

            return back()->with('error', 'تعذر إرسال الفاتورة عبر البريد الإلكتروني حالياً. يرجى المحاولة مرة أخرى لاحقاً.');
        }
    }
}
