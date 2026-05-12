<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOrderEmailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $orderId) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $order = Order::with(['items', 'user'])->find($this->orderId);

        if (! $order) {
            Log::warning('Order email job skipped because the order no longer exists.', [
                'order_id' => $this->orderId,
            ]);

            return;
        }

        if (! $order->user?->email) {
            Log::info('Order email job processed without sending email because the order has no customer email.', [
                'order_id' => $order->id,
            ]);

            return;
        }

        Mail::raw($this->messageBody($order), function (Message $message) use ($order) {
            $message
                ->to($order->user->email)
                ->subject("Order #{$order->id} confirmation");
        });

        Log::info('Order email queued message sent.', [
            'order_id' => $order->id,
            'email' => $order->user->email,
        ]);
    }

    private function messageBody(Order $order): string
    {
        return sprintf(
            "Thank you for your order #%d.\n\nTotal: %s\nStatus: %s",
            $order->id,
            $order->total,
            $order->status,
        );
    }
}
