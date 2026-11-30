<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hall\StoreHallRequest;
use App\Http\Requests\Hall\UpdateHallRequest;
use App\Http\Resources\HallResource;
use App\Models\Hall;
use App\Services\HallService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class HallApiController extends Controller
{
    public function __construct(private readonly HallService $service) {}

    #[OA\Get(
        path: '/halls',
        summary: 'Отримати список залів',
        tags: ['Halls'],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання списку'),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        return HallResource::collection($this->service->paginate());
    }

    #[OA\Get(
        path: '/halls/{hall}',
        summary: 'Отримати зал за ідентифікатором',
        tags: ['Halls'],
        parameters: [new OA\Parameter(name: 'hall', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Успішно'),
            new OA\Response(response: 404, description: 'Не знайдено'),
        ]
    )]
    public function show(Hall $hall): HallResource
    {
        return new HallResource($this->service->withSeatCount($hall));
    }

    #[OA\Post(
        path: '/halls',
        summary: 'Створити зал',
        tags: ['Halls'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'capacity', 'format', 'rows_count'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Зал 1'),
                    new OA\Property(property: 'capacity', type: 'integer', example: 40),
                    new OA\Property(property: 'format', type: 'string', example: 'IMAX'),
                    new OA\Property(property: 'rows_count', type: 'integer', example: 5),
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
    public function store(StoreHallRequest $request): JsonResponse
    {
        $hall = $this->service->create($request->validated());

        return (new HallResource($hall))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/halls/{hall}',
        summary: 'Оновити зал',
        tags: ['Halls'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'hall', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'capacity', 'format', 'rows_count'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Зал 1'),
                    new OA\Property(property: 'capacity', type: 'integer', example: 40),
                    new OA\Property(property: 'format', type: 'string', example: 'IMAX'),
                    new OA\Property(property: 'rows_count', type: 'integer', example: 5),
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
    public function update(UpdateHallRequest $request, Hall $hall): HallResource
    {
        return new HallResource($this->service->update($hall, $request->validated()));
    }

    #[OA\Delete(
        path: '/halls/{hall}',
        summary: 'Видалити зал',
        tags: ['Halls'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'hall', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 204, description: 'Видалено'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
            new OA\Response(response: 403, description: 'Заборонено'),
            new OA\Response(response: 404, description: 'Не знайдено'),
        ]
    )]
    public function destroy(Hall $hall): Response
    {
        $this->authorize('delete', $hall);

        $this->service->delete($hall);

        return response()->noContent();
    }
}
