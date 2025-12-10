<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatusEnum;
use App\Events\OrderChangedEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Order\OrderListRequest;
use App\Http\Requests\Api\Order\OrderStoreRequest;
use App\Http\Requests\Api\Order\OrderUpdateRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Tag;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(OrderStoreRequest $request)
    {
        $order = Order::create([
            'order_number' => Str::upper(Str::random(10)),
            'status' => OrderStatusEnum::pending->value,
            'total_amount' => collect($request->input('items'))->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            }),
        ]);

        foreach ($request->input('items') as $item) {
            $order->items()->create($item);
        }

        if ($request->filled('tags')) {
            $tags = Tag::whereIn('name', $request->input('tags'))->get();
            $order->tags()->attach($tags->pluck('id')->toArray(), ['added_at' => now()]);
        }

        return response(new OrderResource($order), 201);
    }

    public function update(OrderUpdateRequest $request, Order $order)
    {

        $changes = [];

        if ($order->status !== $request->input('status')) {

            $order->update([
                'status' => $request->input('status'),
            ]);

            $changes['status'] = ['old' => $order->status, 'new' => $request->input('status')];

        }

        if ($request->filled('tags')) {

            // Take existed tags
            $oldTags = $order->tags->pluck('name')->toArray();

            $tags = Tag::whereIn('name', $request->input('tags'))->get();
            $order->tags()->sync($tags->pluck('id')->toArray());

            // Take new tags after sync
            $newTags = $order->tags->pluck('name')->toArray();

            if ($oldTags !== $newTags) {
                $changes['tags'] = ['old' => $oldTags, 'new' => $newTags];
            }
        }

        if ($request->filled('items')) {

            $order->items()->delete();
            foreach ($request->input('items') as $item) {
                $order->items()->create($item);
            }
        }

        if (!empty($changes)) {
            event(new OrderChangedEvent($order, $changes));
        }

        return response(new OrderResource($order), 200);

    }

    public function list(OrderListRequest $request)
    {
        $orders = Order::query()
            ->when($request->input('status'), fn($query, $status) => $query->where('status', $status))
            ->when(
                $request->filled('tags'),
                fn($query) => $query->whereHas('tags', fn($q) => $q->whereIn('name', $request->input('tags'))))
            ->with(['tags', 'items'])
            ->get();

        return response(OrderResource::collection($orders), 200);
    }

    public function detailed(Order $order)
    {
        return response(new OrderResource($order), 200);
    }
}
