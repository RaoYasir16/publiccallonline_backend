<?php

namespace App\Services;

use App\Enums\Freelancer\RequestStatusEnum;
use App\Repositories\FreelancerRequestRepository;

class FreelancerRequestService extends BaseService
{
    /**
     * Constructor
     *
     * @param FreelancerRequestRepository $baseRepository
     */
    public function __construct(FreelancerRequestRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }

    /**
     * Store Freelancer Request
     *
     * @param array $data
     * @param int $freelancerId
     * @return void
     */
    public function createRequest(array $data, int $freelancerId): void
    {
        $payload = [
            'user_id' => $freelancerId,
            'status' => RequestStatusEnum::PENDING,
            'data' => $data
        ];
        $this->create($payload);
        // TODO::Generate Notification
    }
}
