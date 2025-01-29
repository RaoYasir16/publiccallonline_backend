<?php

namespace App\Transformers\API;

use App\Models\FreelancerPortfolio;
use League\Fractal\TransformerAbstract;

class FreelancerPortfolioTransformer extends TransformerAbstract
{
    /**
     * @param FreelancerPortfolio $freelancerPortfolio
     * @return array
     */
    public function transform(FreelancerPortfolio $freelancerPortfolio): array
    {
        return [
            'id' => (int)$freelancerPortfolio->id,
            'image' => $freelancerPortfolio->image,
            'image_url' => $freelancerPortfolio->image_url,
        ];
    }
}
