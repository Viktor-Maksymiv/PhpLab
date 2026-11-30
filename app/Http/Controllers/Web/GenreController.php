<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Genre\StoreGenreRequest;
use App\Http\Requests\Genre\UpdateGenreRequest;
use App\Models\Genre;
use App\Services\GenreService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class GenreController extends Controller
{
    public function __construct(private readonly GenreService $service) {}

    public function index(): View
    {
        $items = $this->service->paginate();

        return view('genres.index', compact('items'));
    }

    public function create(): View
    {
        $this->authorize('create', Genre::class);

        return view('genres.create');
    }

    public function store(StoreGenreRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('genres.index')->with('success', 'Жанр успішно створено!');
    }

    public function edit(Genre $genre): View
    {
        $this->authorize('update', $genre);

        return view('genres.edit', ['genre' => $genre]);
    }

    public function update(UpdateGenreRequest $request, Genre $genre): RedirectResponse
    {
        $this->service->update($genre, $request->validated());

        return redirect()->route('genres.index')->with('success', 'Жанр успішно оновлено!');
    }

    public function destroy(Genre $genre): RedirectResponse
    {
        $this->authorize('delete', $genre);

        $this->service->delete($genre);

        return redirect()->route('genres.index')->with('success', 'Жанр успішно видалено!');
    }
}
