<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Showtime\StoreShowtimeRequest;
use App\Http\Requests\Showtime\UpdateShowtimeRequest;
use App\Http\Resources\ShowtimeResource;
use App\Models\Showtime;
use App\Services\ShowtimeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class ShowtimeApiController extends Controller
{
    public function __construct(private readonly ShowtimeService $service) {}

    #[OA\Get(
        path: '/showtimes',
        summary: 'Отримати список сеансів',
        tags: ['Showtimes'],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання списку'),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        return ShowtimeResource::collection($this->service->paginate());
    }

    #[OA\Get(
        path: '/showtimes/{showtime}',
        summary: 'Отримати сеанс за ідентифікатором',
        tags: ['Showtimes'],
        parameters: [new OA\Parameter(name: 'showtime', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Успішно'),
            new OA\Response(response: 404, description: 'Не знайдено'),
        ]
    )]
    public function show(Showtime $showtime): ShowtimeResource
    {
        return new ShowtimeResource($this->service->details($showtime));
    }

    #[OA\Post(
        path: '/showtimes',
        summary: 'Створити сеанс',
        tags: ['Showtimes'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['movie_id', 'hall_id', 'start_at', 'base_price', 'status'],
                properties: [
                    new OA\Property(property: 'movie_id', type: 'integer', example: 1),
                    new OA\Property(property: 'hall_id', type: 'integer', example: 1),
                    new OA\Property(property: 'start_at', type: 'string', example: '2026-12-01 18:00:00'),
                    new OA\Property(property: 'base_price', type: 'number', example: 180.5),
                    new OA\Property(property: 'status', type: 'string', example: 'scheduled'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Створено'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
            new OA\Response(response: 403, description: 'Заборонено'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function store(StoreShowtimeRequest $request): JsonResponse
    {
        $showtime = $this->service->create($request->validated());

        return (new ShowtimeResource($showtime))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/showtimes/{showtime}',
        summary: 'Оновити сеанс',
        tags: ['Showtimes'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'showtime', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['movie_id', 'hall_id', 'start_at', 'base_price', 'status'],
                properties: [
                    new OA\Property(property: 'movie_id', type: 'integer', example: 1),
                    new OA\Property(property: 'hall_id', type: 'integer', example: 1),
                    new OA\Property(property: 'start_at', type: 'string', example: '2026-12-01 18:00:00'),
                    new OA\Property(property: 'base_price', type: 'number', example: 180.5),
                    new OA\Property(property: 'status', type: 'string', example: 'scheduled'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Оновлено'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
            new OA\Response(response: 403, description: 'Заборонено'),
            new OA\Response(response: 404, description: 'Не знайдено'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function update(UpdateShowtimeRequest $request, Showtime $showtime): ShowtimeResource
    {
        return new ShowtimeResource($this->service->update($showtime, $request->validated()));
    }

    #[OA\Delete(
        path: '/showtimes/{showtime}',
        summary: 'Видалити сеанс',
        tags: ['Showtimes'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'showtime', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 204, description: 'Видалено'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
            new OA\Response(response: 403, description: 'Заборонено'),
            new OA\Response(response: 404, description: 'Не знайдено'),
        ]
    )]
    public function destroy(Showtime $showtime): Response
    {
        $this->authorize('delete', $showtime);

        $this->service->delete($showtime);

        return response()->noContent();
    }
}
