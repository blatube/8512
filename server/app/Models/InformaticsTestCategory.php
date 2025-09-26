<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class InformaticsTestCategory extends Model
{
    protected $table = 'informatics_test_categories';

    protected $fillable = [
        'title',
        'created_by',
        'edited_by',
        'deleted',
    ];

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
        ];
    }
}
