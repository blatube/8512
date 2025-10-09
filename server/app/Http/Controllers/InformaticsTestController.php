<?php

namespace App\Http\Controllers;

use App\Models\InformaticsTestQuestion;
use App\Services\InformaticsTestService;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class InformaticsTestController extends Controller
{
    protected InformaticsTestService $informaticsTestService;
    public function __construct(InformaticsTestService $informaticsTestService)
    {
        $this->informaticsTestService = $informaticsTestService;
    }

    public function getCategories(Request $request)
    {
        if ($request->has('withCounters')) {
            return $this->response($this->informaticsTestService->getCategoriesWithCounter());
        }

        return $this->response($this->informaticsTestService->getCategories());
    }

    public function getByCategoryId(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|array',
            'id.*' => 'required|integer|min:1' // каждый элемент массива
        ]);

        $categoryIds  = $validated['id'];

        if (!empty($categoryIds)) {
            new NotFoundHttpException();
        }

        return $this->response($this->informaticsTestService->getByCategoryId($categoryIds));
    }

    public function addQuestion(Request $request)
    {
        $validated = $request->validate([
            'Questions' => 'required|string',
            'Category' => 'required|integer|min:1',
        ]);

        $questions = $validated['Questions'];
        $categoryId = $validated['Category'];

        return $this->informaticsTestService->addQuestion($categoryId, $questions);
    }

    public function getQuestions(Request $request)
    {
        if ($request->has('title')) {
            return $this->response(
                $this->informaticsTestService->findByTitleContaining($request->query('title')),
            );
        }
    }
}
