<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\ServiceDictionary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    private const string RUNTIME = 'Laravel / PHP';

    public function index(Request $request, ServiceDictionary $dictionary): JsonResponse
    {
        $query = mb_substr($request->string('q')->toString(), 0, 100);
        $services = $dictionary->search($query);

        return $this->json([
            'runtime' => self::RUNTIME,
            'query' => $query,
            'count' => $services->count(),
            'data' => $services,
        ]);
    }

    public function show(ServiceDictionary $dictionary, string $slug): JsonResponse
    {
        $service = $dictionary->find($slug);

        return $service === null
            ? $this->json(['runtime' => self::RUNTIME, 'message' => 'Service not found.'], 404)
            : $this->json(['runtime' => self::RUNTIME, 'data' => $service]);
    }

    /** @param array<string, mixed> $body */
    private function json(array $body, int $status = 200): JsonResponse
    {
        return response()->json($body, $status, options: JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
