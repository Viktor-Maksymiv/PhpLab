<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\StoreTicketRequest;
use App\Http\Requests\Ticket\UpdateTicketRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class TicketApiController extends Controller
{
    public function __construct(private readonly TicketService $service) {}

    #[OA\Get(
        path: '/tickets',
        summary: 'Отримати список квитків',
        tags: ['Tickets'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання списку'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Ticket::class);

        return TicketResource::collection($this->service->paginateFor($request->user()));
    }

    #[OA\Get(
        path: '/tickets/{ticket}',
        summary: 'Отримати квиток за ідентифікатором',
        tags: ['Tickets'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'ticket', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Успішно'),
            new OA\Response(response: 404, description: 'Не знайдено'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
            new OA\Response(response: 403, description: 'Заборонено'),
        ]
    )]
    public function show(Ticket $ticket): TicketResource
    {
        $this->authorize('view', $ticket);

        return new TicketResource($this->service->details($ticket));
    }

    #[OA\Post(
        path: '/tickets',
        summary: 'Створити квиток',
        tags: ['Tickets'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['order_id', 'showtime_id', 'seat_id', 'price', 'status'],
                properties: [
                    new OA\Property(property: 'order_id', type: 'integer', example: 1),
                    new OA\Property(property: 'showtime_id', type: 'integer', example: 1),
                    new OA\Property(property: 'seat_id', type: 'integer', example: 12),
                    new OA\Property(property: 'price', type: 'number', example: 180.5),
                    new OA\Property(property: 'status', type: 'string', example: 'reserved'),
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
    public function store(StoreTicketRequest $request): JsonResponse
    {
        $ticket = $this->service->create($request->validated(), $request->user());

        return (new TicketResource($ticket))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/tickets/{ticket}',
        summary: 'Оновити квиток',
        tags: ['Tickets'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'ticket', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['order_id', 'showtime_id', 'seat_id', 'price', 'status'],
                properties: [
                    new OA\Property(property: 'order_id', type: 'integer', example: 1),
                    new OA\Property(property: 'showtime_id', type: 'integer', example: 1),
                    new OA\Property(property: 'seat_id', type: 'integer', example: 12),
                    new OA\Property(property: 'price', type: 'number', example: 180.5),
                    new OA\Property(property: 'status', type: 'string', example: 'reserved'),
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
    public function update(UpdateTicketRequest $request, Ticket $ticket): TicketResource
    {
        return new TicketResource($this->service->update($ticket, $request->validated()));
    }

    #[OA\Delete(
        path: '/tickets/{ticket}',
        summary: 'Видалити квиток',
        tags: ['Tickets'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'ticket', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 204, description: 'Видалено'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
            new OA\Response(response: 403, description: 'Заборонено'),
            new OA\Response(response: 404, description: 'Не знайдено'),
        ]
    )]
    public function destroy(Ticket $ticket): Response
    {
        $this->authorize('delete', $ticket);

        $this->service->delete($ticket);

        return response()->noContent();
    }
}
