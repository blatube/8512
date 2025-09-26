<?php

namespace App\Http\Controllers;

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

    public function getCategoreisWithCounter()
    {
        return $this->response($this->informaticsTestService->getCategoreisWithCounter());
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
}
