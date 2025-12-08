<?php

namespace App\Repositories;

use App\Models\InformaticsTestQuestion;

class InformaticsTestQuestionRepository
{
    public function getByCategoryId(array $categoryId)
    {
        return InformaticsTestQuestion::query()->whereIn("category_id", $categoryId)->get();
    }

    public function getByTitle(string $title): ?InformaticsTestQuestion
    {
        return InformaticsTestQuestion::query()->where("title", $title)->first();
    }

    public function findByTitleContaining(string $query)
    {
        return InformaticsTestQuestion::query()->where("title", 'like', '%' . $query . '%')->limit(2)->get();
    }

    public function create(int $categoryId, array $options): InformaticsTestQuestion
    {
        return InformaticsTestQuestion::query()->create([
            'category_id' => $categoryId,
            'title' => $options['title'],
            'options' => json_encode($options['options']),
            'answers' => json_encode($options['answers']),
            'type' => $options['type'],
            'created_by' => 1,
        ]);
    }
}
