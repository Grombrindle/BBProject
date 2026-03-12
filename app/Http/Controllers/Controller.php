<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Traits\ResponseTrait;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests, ResponseTrait;

    /**
     * Paginate and return a resource collection with metadata.
     *
     * @param \Illuminate\Pagination\LengthAwarePaginator $paginator
     * @param string $resourceClass
     * @return \Illuminate\Http\JsonResponse
     */
    protected function paginatedResponse($paginator, string $resourceClass)
    {
        return $this->successResponse([
            'data' => $resourceClass::collection($paginator->items()),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'path' => $paginator->path(),
                'next_page_url' => $paginator->nextPageUrl(),
                'prev_page_url' => $paginator->previousPageUrl(),
            ]
        ], 'Data retrieved successfully');
    }
}