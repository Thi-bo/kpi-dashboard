<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KpiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'total_countries'    => $this->resource['total_countries'],
            'total_continents'   => $this->resource['total_continents'],
            'continents'         => $this->resource['continents'],
            'total_population'   => $this->resource['total_population'],
            'average_population' => $this->resource['average_population'],
            'most_populous_country' => [
                'name'       => $this->resource['most_populous_country']['name'],
                'population' => $this->resource['most_populous_country']['population'],
                'flag'       => $this->resource['most_populous_country']['flag'],
                'region'     => $this->resource['most_populous_country']['region'],
            ],
            'computed_at' => $this->resource['computed_at'],
        ];
    }
}
