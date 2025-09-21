<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class LowStockNotification extends Notification
{
    use Queueable;

    protected $item;

    public function __construct($item)
    {
        $this->item = $item;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Stok Barang Menipis',
            'message' => "Stok barang '{$this->item->name}' tersisa {$this->item->stock}",
            'item_id' => $this->item->id
        ];
    }

    public function toBroadcast($notifiable)
{
    return new BroadcastMessage([
        'title' => 'Stok Barang Menipis',
        'message' => "Stok barang '{$this->item->name}' tersisa {$this->item->stock}",
        'item_id' => $this->item->id,
    ]);
}
}