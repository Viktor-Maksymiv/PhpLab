<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\StoreTicketRequest;
use App\Http\Requests\Ticket\UpdateTicketRequest;
use App\Models\Ticket;
use App\Services\TicketService;
use App\Support\FormOptions;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(private readonly TicketService $service) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Ticket::class);

        $items = $this->service->paginateFor($request->user());

        return view('tickets.index', compact('items'));
    }

    public function show(Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        return view('tickets.show', ['ticket' => $this->service->details($ticket)]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Ticket::class);

        return view('tickets.create', $this->options($request));
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request->user());

        return redirect()->route('tickets.index')->with('success', 'Квиток успішно створено!');
    }

    public function edit(Request $request, Ticket $ticket): View
    {
        $this->authorize('update', $ticket);

        return view('tickets.edit', ['ticket' => $ticket] + $this->options($request));
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->service->update($ticket, $request->validated());

        return redirect()->route('tickets.index')->with('success', 'Квиток успішно оновлено!');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $this->authorize('delete', $ticket);

        $this->service->delete($ticket);

        return redirect()->route('tickets.index')->with('success', 'Квиток успішно видалено!');
    }

    private function options(Request $request): array
    {
        return [
            'orders' => FormOptions::orders($request->user()),
            'showtimes' => FormOptions::showtimes(),
            'seats' => FormOptions::seats(),
        ];
    }
}
