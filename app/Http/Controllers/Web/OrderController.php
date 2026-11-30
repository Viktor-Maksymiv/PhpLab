<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\PayOrderRequest;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use App\Support\FormOptions;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $service) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Order::class);

        $items = $this->service->paginateFor($request->user());

        return view('orders.index', compact('items'));
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        return view('orders.show', ['order' => $this->service->details($order)]);
    }

    public function create(): View
    {
        $this->authorize('create', Order::class);

        return view('orders.create', $this->options());
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request->user());

        return redirect()->route('orders.index')->with('success', 'Замовлення успішно створено!');
    }

    public function edit(Order $order): View
    {
        $this->authorize('update', $order);

        return view('orders.edit', ['order' => $order] + $this->options());
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        $this->service->update($order, $request->validated(), $request->user());

        return redirect()->route('orders.index')->with('success', 'Замовлення успішно оновлено!');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $this->authorize('delete', $order);

        $this->service->delete($order);

        return redirect()->route('orders.index')->with('success', 'Замовлення успішно видалено!');
    }

    public function pay(PayOrderRequest $request, Order $order): RedirectResponse
    {
        $this->service->pay($order, $request->validated('method'));

        return redirect()->route('orders.show', $order)->with('success', 'Оплату успішно проведено!');
    }

    private function options(): array
    {
        return ['users' => FormOptions::users(), 'showtimes' => FormOptions::showtimes()];
    }
}
