<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\PayOrderRequest;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class OrderApiController extends Controller
{
    public function __construct(private readonly OrderService $service) {}

    #[OA\Get(
        path: '/orders',
        summary: 'Отримати список замовлень',
        tags: ['Orders'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання списку'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Order::class);

        return OrderResource::collection($this->service->paginateFor($request->user()));
    }

    #[OA\Get(
        path: '/orders/{order}',
        summary: 'Отримати замовлення за ідентифікатором',
        tags: ['Orders'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Успішно'),
            new OA\Response(response: 404, description: 'Не знайдено'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
            new OA\Response(response: 403, description: 'Заборонено'),
        ]
    )]
    public function show(Order $order): OrderResource
    {
        $this->authorize('view', $order);

        return new OrderResource($this->service->details($order));
    }

    #[OA\Post(
        path: '/orders',
        summary: 'Створити замовлення',
        tags: ['Orders'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['showtime_id', 'status'],
                properties: [
                    new OA\Property(property: 'showtime_id', type: 'integer', example: 1),
                    new OA\Property(property: 'status', type: 'string', example: 'pending'),
                    new OA\Property(property: 'user_id', type: 'integer', example: 2),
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
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->service->create($request->validated(), $request->user());

        return (new OrderResource($order))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/orders/{order}',
        summary: 'Оновити замовлення',
        tags: ['Orders'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['showtime_id', 'status'],
                properties: [
                    new OA\Property(property: 'showtime_id', type: 'integer', example: 1),
                    new OA\Property(property: 'status', type: 'string', example: 'pending'),
                    new OA\Property(property: 'user_id', type: 'integer', example: 2),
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
    public function update(UpdateOrderRequest $request, Order $order): OrderResource
    {
        return new OrderResource($this->service->update($order, $request->validated(), $request->user()));
    }

    #[OA\Delete(
        path: '/orders/{order}',
        summary: 'Видалити замовлення',
        tags: ['Orders'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 204, description: 'Видалено'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
            new OA\Response(response: 403, description: 'Заборонено'),
            new OA\Response(response: 404, description: 'Не знайдено'),
        ]
    )]
    public function destroy(Order $order): Response
    {
        $this->authorize('delete', $order);

        $this->service->delete($order);

        return response()->noContent();
    }

    #[OA\Post(
        path: '/orders/{order}/payment',
        summary: 'Оплатити замовлення',
        tags: ['Orders'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['method'],
                properties: [
                    new OA\Property(property: 'method', type: 'string', example: 'card'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Оплату проведено'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
            new OA\Response(response: 403, description: 'Заборонено'),
            new OA\Response(response: 404, description: 'Не знайдено'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function pay(PayOrderRequest $request, Order $order): OrderResource
    {
        return new OrderResource($this->service->pay($order, $request->validated('method')));
    }
}
