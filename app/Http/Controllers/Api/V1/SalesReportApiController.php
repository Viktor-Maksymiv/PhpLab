<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class SalesReportApiController extends Controller
{
    public function __construct(private readonly ReportService $service) {}

    #[OA\Get(
        path: '/reports/sales',
        summary: 'Звіт про продажі квитків',
        tags: ['Reports'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Підсумки продажів'),
            new OA\Response(response: 401, description: 'Не авторизовано'),
            new OA\Response(response: 403, description: 'Заборонено'),
        ]
    )]
    public function __invoke(): JsonResponse
    {
        $this->authorize('view-sales-report');

        return response()->json(['data' => $this->service->salesSummary()]);
    }
}
