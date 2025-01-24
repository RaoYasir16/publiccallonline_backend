<?php

namespace App\Services;

use App\Enums\Freelancer\RequestStatusEnum;
use App\Models\FreelancerProfileUpdateRequest;
use App\Models\User;
use App\Repositories\FreelancerProfileUpdateRequestRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FreelancerProfileUpdateRequestService extends BaseService
{
    /**
     * Constructor
     *
     * @param FreelancerProfileUpdateRequestRepository $baseRepository
     */
    public function __construct(FreelancerProfileUpdateRequestRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }

    /**
     * Create New Profile Update Request or update the pending one
     *
     * @param User $user
     * @param array $data
     * @return void
     */
    public function updateOrCreateProfileUpdateRequest(User $user, array $data): void
    {
        $exitingPendingRequest = $this->firstWhere([
            ['user_id', '=', $user->id],
            ['status', '=', RequestStatusEnum::PENDING->value],
        ]);

        if ( ! empty($data['image'])) {
            // TODO::Remove old image
            $data['profile_picture'] = Storage::disk('public')->put(FreelancerProfileUpdateRequest::PROFILE_PICTURE_STORAGE_DIRECTORY, $data['image']);
            unset($data['image']);
        } else {
            unset($data['profile_picture'], $data['image']);

        }

        if ($exitingPendingRequest) {
            // Validate $data
            $validData = array_filter($data, function ($value) {
                return !is_null($value) && $value !== ''; // Filter out null and empty string values
            });

            if (!count($validData)) {
                throw new \Exception('Invalid Data provided', 422);
            }
            $mergedData = array_replace($exitingPendingRequest->data, $validData);
            $this->update($exitingPendingRequest->id, ['data' => $mergedData]);
        } else {
            $this->create([
                'user_id' => $user->id,
                'status' => RequestStatusEnum::PENDING,
                'data' => $data
            ]);
        }
        // TODO::Generate Notification for Admin
    }
}
