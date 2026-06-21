<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;

class SendLaundryNotification implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function handle(): void
    {
        \Log::info(
            'Notifikasi Laundry: ' .
            $this->order->nomor_antrian .
            ' | Layanan: ' .
            $this->order->layanan .
            ' | Status: ' .
            $this->order->status
        );
    }
}