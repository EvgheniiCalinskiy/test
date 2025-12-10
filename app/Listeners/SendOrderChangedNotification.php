<?php

namespace App\Listeners;

use App\Events\OrderChangedEvent;
use App\Notifications\OrderChangedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderChangedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderChangedEvent $event): void
    {
        $order = $event->order;
        $changes = $event->changes;

        $user = $order->user;

        $user->notify(new OrderChangedNotification($event->order, $event->changes));
    }
}
