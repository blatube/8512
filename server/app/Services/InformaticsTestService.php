<?php

namespace App\Services;

use App\Models\InformaticsTestQuestion;
use App\Repositories\InformaticsTesCategoryRepository;
use App\Repositories\InformaticsTestQuestionRepository;

class InformaticsTestService
{
    protected InformaticsTestQuestionRepository $informaticsTestQuestionRepository;
    protected InformaticsTesCategoryRepository $informaticsTestCategoryRepository;

    public function __construct(InformaticsTestQuestionRepository $informaticsTestQuestionRepository,
    InformaticsTesCategoryRepository $informaticsTestCategoryRepository
    )
    {
        $this->informaticsTestQuestionRepository = $informaticsTestQuestionRepository;
        $this->informaticsTestCategoryRepository = $informaticsTestCategoryRepository;
    }
    public function getByCategoryId(array $categoryIds)
    {
       return $this->informaticsTestQuestionRepository->getByCategoryId($categoryIds);
    }

    public function getCategoreisWithCounter()
    {
        return $this->informaticsTestCategoryRepository->getWithCounters();
    }
}
