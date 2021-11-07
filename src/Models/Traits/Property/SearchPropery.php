<?php

namespace Jeffpereira\RealEstate\Models\Traits\Property;

use Illuminate\Database\Eloquent\Builder;

trait SearchPropery
{

    public function scopeSearch(Builder $query, string $search)
    {
        return $query->searchSubType($search);
        // ->searchType($search);
    }

    public function scopeSearchSubType(Builder $query, $search)
    {
        return $query->whereHas('sub_type', function ($subQuery) use ($search) {
            return $subQuery->whereRaw("MATCH(name) AGAINST('$search')");
            // ->search($search)
            // ->whereHas('type', function ($subQueryType) use ($search) {
            //     return $subQueryType->search($search);
            // });
        })

            // return $query->join('sub_types', function ($subQuery) use ($search) {
            //     $subQuery->on('sub_types.id', 'properties.sub_type_id')
            //         ->whereRaw("MATCH(sub_types.name) AGAINST('$search')");
            // }) //->orWhere('sub_t.name', 'like', "%" . $search . "%")

            // collect(explode(' ', $search))->each(function ($string) use (&$query) {
            //     $query->orWhere('sub_t.name', 'like', "%" . $string . "%");
            // });
            // $query
            // ->whereRaw(
            //     "MATCH(sub_t.name) AGAINST(?)",
            //     array($search)
            // );
        ;
    }

    public function scopeSearchType(Builder $query, $search)
    {
        return $query->join('types', function ($subQuery) use ($search) {
            $subQuery->on('types.id', 'sub_types.type_id')
                ->whereRaw("MATCH(types.name) AGAINST('$search')");
        }) //->orWhere('tp.name', 'like', "%" . $search . "%")
            // collect(explode(' ', $search))->each(function ($string) use (&$query) {
            //     $query->orWhere('tp.name', 'like', "%" . $string . "%");
            // });
            // $query
            // ->whereRaw(
            //     "MATCH(tp.name) AGAINST(?)",
            //     array($search)
            // );
        ;
    }
}
