<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seat\StoreSeatRequest;
use App\Http\Requests\Seat\UpdateSeatRequest;
use App\Models\Seat;
use App\Services\SeatService;
use App\Support\FormOptions;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SeatController extends Controller
{
    public function __construct(private readonly SeatService $service) {}

    public function index(): View
    {
        $items = $this->service->paginate();

        return view('seats.index', compact('items'));
    }

    public function create(): View
    {
        $this->authorize('create', Seat::class);

        return view('seats.create', ['halls' => FormOptions::halls()]);
    }

    public function store(StoreSeatRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('seats.index')->with('success', 'Місце успішно створено!');
    }

    public function edit(Seat $seat): View
    {
        $this->authorize('update', $seat);

        return view('seats.edit', ['seat' => $seat, 'halls' => FormOptions::halls()]);
    }

    public function update(UpdateSeatRequest $request, Seat $seat): RedirectResponse
    {
        $this->service->update($seat, $request->validated());

        return redirect()->route('seats.index')->with('success', 'Місце успішно оновлено!');
    }

    public function destroy(Seat $seat): RedirectResponse
    {
        $this->authorize('delete', $seat);

        $this->service->delete($seat);

        return redirect()->route('seats.index')->with('success', 'Місце успішно видалено!');
    }
}
