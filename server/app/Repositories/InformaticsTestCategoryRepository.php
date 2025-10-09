<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class InformaticsTestCategoryRepository
{
    public function getCategories()
    {
        return DB::table("informatics_test_categories as ic")
            ->get();
    }

    public function getWithCounters()
    {
        return DB::table("informatics_test_categories as ic")
            ->join('informatics_test_questions as iq', 'ic.id', '=', 'iq.category_id')
            ->select(
                'ic.title',
                'ic.id',
                DB::raw('COUNT(iq.id) as count')
            )
            ->groupBy('ic.id', 'ic.title')
            ->get();
    }
}
