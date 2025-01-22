<?php

namespace App\Repositories;

use App\Models\Country;

class CountryRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(Country $model)
    {
        parent::__construct($model);
    }
}
