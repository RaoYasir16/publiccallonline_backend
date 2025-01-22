<?php

namespace App\Services;

use App\Enums\Freelancer\RequestStatusEnum;
use App\Enums\User\UserTypeEnum;
use App\Repositories\FreelancerRequestRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

    /**
     * Update Freelancer Request
     *
     * @throws \Exception
     */
    public function adminUpdateRequest(int $requestId, array $data): void
    {
        try {
            DB::beginTransaction();
            $freelancerRequest = $this->findOrFail($requestId, ['user']);
            if ($freelancerRequest->status == RequestStatusEnum::APPROVED) {
                throw new \Exception("Can't update already approved request", 422);
            }
            if ($data['status'] == RequestStatusEnum::APPROVED->value) {
                $user = $freelancerRequest->user;
                // Make user freelancer
                $user->update(['user_type' => UserTypeEnum::FREELANCER]);
                $user->freelancerDetail()->updateOrCreate(['user_id' => $user->id], [
                    'category_id' => $freelancerRequest->data['category_id'],
                    'about' => $freelancerRequest->data['about'],
                    'whatsapp_number' => $freelancerRequest->data['whatsapp_number'],
                ]);
                // TODO:: Generate Notification
            } else {
                // TODO:: Generate Notification
            }

            // Update Request
            $this->update($requestId, $data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
