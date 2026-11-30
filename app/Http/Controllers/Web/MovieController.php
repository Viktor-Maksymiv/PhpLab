<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Movie\StoreMovieRequest;
use App\Http\Requests\Movie\UpdateMovieRequest;
use App\Models\Movie;
use App\Services\MovieService;
use App\Support\FormOptions;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MovieController extends Controller
{
    public function __construct(private readonly MovieService $service) {}

    public function index(): View
    {
        $items = $this->service->paginate();

        return view('movies.index', compact('items'));
    }

    public function show(Movie $movie): View
    {
        return view('movies.show', ['movie' => $this->service->details($movie)]);
    }

    public function create(): View
    {
        $this->authorize('create', Movie::class);

        return view('movies.create', ['genres' => FormOptions::genres()]);
    }

    public function store(StoreMovieRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('movies.index')->with('success', 'Фільм успішно створено!');
    }

    public function edit(Movie $movie): View
    {
        $this->authorize('update', $movie);

        return view('movies.edit', ['movie' => $movie, 'genres' => FormOptions::genres()]);
    }

    public function update(UpdateMovieRequest $request, Movie $movie): RedirectResponse
    {
        $this->service->update($movie, $request->validated());

        return redirect()->route('movies.index')->with('success', 'Фільм успішно оновлено!');
    }

    public function destroy(Movie $movie): RedirectResponse
    {
        $this->authorize('delete', $movie);

        $this->service->delete($movie);

        return redirect()->route('movies.index')->with('success', 'Фільм успішно видалено!');
    }
}
