<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param Order $order
     * @param string $paymentMethod 'MoMo' | 'COD'
     */
    public function __construct(
        public Order $order,
        public string $paymentMethod = 'MoMo'
    ) {
    }

    /**
     * Tiêu đề email
     */
    public function envelope(): Envelope
    {
        $subject = $this->paymentMethod === 'MoMo'
            ? 'Xác nhận thanh toán thành công đơn hàng #' . $this->order->id . ' · Theia & Co.'
            : 'Xác nhận đặt hàng thành công #' . $this->order->id . ' (COD) · Theia & Co.';

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Giao diện HTML của email
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.payment_success',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
