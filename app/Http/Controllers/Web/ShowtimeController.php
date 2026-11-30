<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Showtime\StoreShowtimeRequest;
use App\Http\Requests\Showtime\UpdateShowtimeRequest;
use App\Models\Showtime;
use App\Services\ShowtimeService;
use App\Support\FormOptions;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ShowtimeController extends Controller
{
    public function __construct(private readonly ShowtimeService $service) {}

    public function index(): View
    {
        $items = $this->service->paginate();

        return view('showtimes.index', compact('items'));
    }

    public function show(Showtime $showtime): View
    {
        return view('showtimes.show', ['showtime' => $this->service->details($showtime)]);
    }

    public function create(): View
    {
        $this->authorize('create', Showtime::class);

        return view('showtimes.create', ['movies' => FormOptions::movies(), 'halls' => FormOptions::halls()]);
    }

    public function store(StoreShowtimeRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('showtimes.index')->with('success', 'Сеанс успішно створено!');
    }

    public function edit(Showtime $showtime): View
    {
        $this->authorize('update', $showtime);

        return view('showtimes.edit', ['showtime' => $showtime, 'movies' => FormOptions::movies(), 'halls' => FormOptions::halls()]);
    }

    public function update(UpdateShowtimeRequest $request, Showtime $showtime): RedirectResponse
    {
        $this->service->update($showtime, $request->validated());

        return redirect()->route('showtimes.index')->with('success', 'Сеанс успішно оновлено!');
    }

    public function destroy(Showtime $showtime): RedirectResponse
    {
        $this->authorize('delete', $showtime);

        $this->service->delete($showtime);

        return redirect()->route('showtimes.index')->with('success', 'Сеанс успішно видалено!');
    }
}
