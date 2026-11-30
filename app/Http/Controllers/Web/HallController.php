<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hall\StoreHallRequest;
use App\Http\Requests\Hall\UpdateHallRequest;
use App\Models\Hall;
use App\Services\HallService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class HallController extends Controller
{
    public function __construct(private readonly HallService $service) {}

    public function index(): View
    {
        $items = $this->service->paginate();

        return view('halls.index', compact('items'));
    }

    public function show(Hall $hall): View
    {
        return view('halls.show', ['hall' => $this->service->details($hall)]);
    }

    public function create(): View
    {
        $this->authorize('create', Hall::class);

        return view('halls.create');
    }

    public function store(StoreHallRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('halls.index')->with('success', 'Зал успішно створено!');
    }

    public function edit(Hall $hall): View
    {
        $this->authorize('update', $hall);

        return view('halls.edit', ['hall' => $hall]);
    }

    public function update(UpdateHallRequest $request, Hall $hall): RedirectResponse
    {
        $this->service->update($hall, $request->validated());

        return redirect()->route('halls.index')->with('success', 'Зал успішно оновлено!');
    }

    public function destroy(Hall $hall): RedirectResponse
    {
        $this->authorize('delete', $hall);

        $this->service->delete($hall);

        return redirect()->route('halls.index')->with('success', 'Зал успішно видалено!');
    }
}
