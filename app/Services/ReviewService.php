<?php

namespace App\Services;

use App\Repositories\ReviewRepository;

class ReviewService extends BaseService
{
    /**
     * Constructor
     *
     * @param ReviewRepository $baseRepository
     */
    public function __construct(ReviewRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
