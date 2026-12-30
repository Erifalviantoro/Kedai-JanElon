<?php

namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $message;
    protected $orderId;
    protected $orderNumber;
    protected $type;

    public function __construct(
        $title,
        $message,
        $orderId,
        $orderNumber,
        $type = 'pesanan'
    ) {
        $this->title = $title;
        $this->message = $message;
        $this->orderId = $orderId;
        $this->orderNumber = $orderNumber;
        $this->type = $type;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'order_id' => $this->orderId,
            'order_number' => $this->orderNumber,
            'type' => $this->type,
        ];
    }
}
