<?php

namespace App\Repositories;

use App\Models\InformaticsTestQuestion;

class InformaticsTestQuestionRepository
{
    public function getByCategoryId(array $categoryId)
    {
        return InformaticsTestQuestion::query()->whereIn("category_id", $categoryId)->get();
    }
}
