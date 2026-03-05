<?php

namespace App\Services;

use App\Messages\GeneralMessages;
use App\Messages\KpiMessages;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KpiService
{
    private const CACHE_KEY = 'kpi_countries_data';
    private const CACHE_TTL = 3600;

    public function getKpi(string $lang = 'fr'): array
    {
        try {
            $countries = $this->fetchCountries($lang);

            if ($countries === null) {
                return [
                    'status'  => 503,
                    'success' => false,
                    'data'    => null,
                    'message' => KpiMessages::get('fetch.api_error', $lang),
                ];
            }

            if (empty($countries)) {
                return [
                    'status'  => 204,
                    'success' => false,
                    'data'    => null,
                    'message' => KpiMessages::get('fetch.empty', $lang),
                ];
            }

            $kpi = $this->calculateKpi($countries);

            return [
                'status'  => 200,
                'success' => true,
                'data'    => $kpi,
                'message' => KpiMessages::get('fetch.success', $lang),
            ];
        } catch (\Throwable $e) {
            Log::error('KpiService::getKpi - Erreur inattendue', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return [
                'status'  => 500,
                'success' => false,
                'data'    => null,
                'message' => GeneralMessages::get('error.production', $lang),
            ];
        }
    }

    private function fetchCountries(string $lang): ?array
    {
        $url = config('services.rest_countries.url', 'https://restcountries.com/v3.1/all');

        $cached = Cache::get(self::CACHE_KEY);
        if ($cached !== null) {
            return $cached;
        }

        try {
            $response = Http::timeout(30)->get($url);

            if ($response->successful()) {
                $data = $response->json();
                Cache::put(self::CACHE_KEY, $data, self::CACHE_TTL);

                return $data;
            }

            Log::warning('KpiService::fetchCountries - Réponse API non-succès', [
                'status' => $response->status(),
                'url'    => $url,
            ]);

            return null;
        } catch (\Throwable $e) {
            Log::error('KpiService::fetchCountries - Exception HTTP', [
                'message' => $e->getMessage(),
                'url'     => $url,
            ]);

            return null;
        }
    }

    private function calculateKpi(array $countries): array
    {
        $totalCountries = count($countries);

        $continents = collect($countries)
            ->flatMap(fn ($country) => $country['continents'] ?? [])
            ->unique()
            ->values()
            ->toArray();

        $totalContinents = count($continents);

        $populations = collect($countries)
            ->map(fn ($country) => $country['population'] ?? 0)
            ->filter(fn ($pop) => $pop > 0);

        $totalPopulation = $populations->sum();

        $averagePopulation = $totalCountries > 0
            ? (int) round($totalPopulation / $totalCountries)
            : 0;

        $mostPopulousCountry = collect($countries)
            ->sortByDesc(fn ($country) => $country['population'] ?? 0)
            ->first();

        return [
            'total_countries'    => $totalCountries,
            'total_continents'   => $totalContinents,
            'continents'         => $continents,
            'total_population'   => $totalPopulation,
            'average_population' => $averagePopulation,
            'most_populous_country' => [
                'name'       => $mostPopulousCountry['name']['common'] ?? 'N/A',
                'population' => $mostPopulousCountry['population'] ?? 0,
                'flag'       => $mostPopulousCountry['flag'] ?? null,
                'region'     => $mostPopulousCountry['region'] ?? null,
            ],
            'computed_at' => now()->toIso8601String(),
        ];
    }
}
