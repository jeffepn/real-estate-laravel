<?php

namespace Jeffpereira\RealEstate\Models\Traits\Property;

use Illuminate\Database\Eloquent\Builder;

trait SearchPropery
{

    public function scopeSearch(Builder $query, string $search)
    {
        return $query->searchSubType($search);
    }

    public function scopeSearchSubType(Builder $query, $search)
    {
        return $query->join('sub_types as sub_t', function ($subQuery) use ($search) {
            $subQuery->on('sub_t.id', 'properties.sub_type_id')
                ->where('name', 'like', "%" . $search . "%")
                ->orWhereRaw(
                    "MATCH(name) AGAINST(?)",
                    array($search)
                );
        });
    }
}
