<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\PublicWidgetService;
use Illuminate\Http\JsonResponse;

class PublicWidgetController extends Controller
{
    public function index(PublicWidgetService $widgetService): JsonResponse
    {
        $settings = Setting::whereIn('key', [
            'district_name',
            'prayer_city_id',
        ])->pluck('value', 'key');

        $adm4Code = $widgetService->resolveAdm4Code(
            null,
            $settings['district_name'] ?? null,
        );

        return response()->json([
            'weather' => $widgetService->getWeather($adm4Code),
            'quake' => $widgetService->getLatestQuake(),
            'prayer' => $widgetService->getPrayerTimes($settings['prayer_city_id'] ?? null),
        ]);
    }
}
