<?php

namespace App\Http\Controllers;

use App\Models\AppConfig;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppConfigController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(AppConfig::all());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:255'],
            'domain'   => ['required', 'string', 'max:255', 'unique:app_configs,domain'],
            'config'   => ['nullable', 'array'],
            'status'   => ['in:active,inactive'],
        ]);

        $appConfig = AppConfig::create($validated);

        return response()->json($appConfig, 201);
    }

    public function findByDomain(string $domain): JsonResponse
    {
        $appConfig = AppConfig::where('domain', $domain)->firstOrFail();

        return response()->json($appConfig);
    }

    public function show(string $app_id): JsonResponse
    {
        $appConfig = AppConfig::findOrFail($app_id);

        return response()->json($appConfig);
    }

    public function update(Request $request, string $app_id): JsonResponse
    {
        $appConfig = AppConfig::findOrFail($app_id);

        $validated = $request->validate([
            'app_name' => ['sometimes', 'string', 'max:255'],
            'domain'   => ['sometimes', 'string', 'max:255', 'unique:app_configs,domain,' . $app_id . ',app_id'],
            'config'   => ['nullable', 'array'],
            'status'   => ['sometimes', 'in:active,inactive'],
        ]);

        $appConfig->update($validated);

        return response()->json($appConfig);
    }

    public function destroy(string $app_id): JsonResponse
    {
        AppConfig::findOrFail($app_id)->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
