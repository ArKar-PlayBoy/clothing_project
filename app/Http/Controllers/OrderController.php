<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CartItem;
use App\Services\OrderService;
use App\Http\Requests\CheckoutRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    // USER ORDERS
    public function userIndex()
    {
        $orders = Order::with(['items.product.primaryImage', 'payment'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.user.orders', compact('orders'));
    }

    public function userShow(string $orderNumber)
    {
        $order = Order::with(['items.product.primaryImage', 'items.variant', 'payment', 'user'])
            ->where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('frontend.user.order-show', compact('order'));
    }

    public function showCheckout()
    {
        $userId = Auth::id();
        $cartItems = CartItem::with(['product.primaryImage', 'variant.inventory'])
            ->where('user_id', $userId)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $subtotal = $cartItems->sum(function ($item) {
            $price = $item->variant?->price ?? $item->product->price;
            return $price * $item->quantity;
        });

        return view('frontend.checkout.index', compact('cartItems', 'subtotal'));
    }

    public function checkout(CheckoutRequest $request)
    {
        try {
            $order = $this->orderService->createOrder($request->validated());
            return redirect()->route('orders.show', $order->order_number)->with('success', 'Order placed successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // ADMIN ORDERS
    public function adminIndex()
    {
        Gate::authorize('viewAny', Order::class);

        $orders = Order::with(['user', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function adminShow(int $id)
    {
        $order = Order::with(['items.product.primaryImage', 'items.variant', 'payment', 'user'])
            ->findOrFail($id);

        Gate::authorize('view', $order);

        return view('admin.orders.show', compact('order'));
    }

    public function adminUpdateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => ['required', 'in:pending,paid,processing,shipped,completed,cancelled'],
        ]);

        $order = Order::findOrFail($id);
        Gate::authorize('updateStatus', $order);
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated');
    }
}
