<?php

namespace Jeffpereira\RealEstate\Services\Property;

use Illuminate\Support\Arr;
use Jeffpereira\RealEstate\Models\Property\Property;

class PropertyService
{
    const KEY_SEARCH = 'search';
    /**
     * @var array
     */
    public $paramsSearch = [];


    public function search(int $paginate = null)
    {
        $properties = Property::query();

        if (Arr::has($this->paramsSearch, self::KEY_SEARCH)) {
            $properties
                ->selectRaw("*,MATCH(sub_types.name)AGAINST('" . $this->paramsSearch[self::KEY_SEARCH] . "')")
                ->select('properties.id', 'properties.*')
                ->search($this->paramsSearch[self::KEY_SEARCH]);
        }


        return $paginate ? $properties->paginate($paginate) : $properties->get();
    }

    public function setParamsSearch(array $params): self
    {
        $this->paramsSearch = $params;
        return $this;
    }
}
