<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class InformaticsTestQuestion extends Model
{
    protected $table = 'informatics_test_questions';

    protected $fillable = [
        'title',
        'category_id',
        'options',
        'answers',
        'type',
        'created_by',
        'edited_by',
        'deleted',
    ];

    public function jsonSerialize(): array
    {
        $arrayOptions = json_decode($this->options, true);
        $options = array_map(function ($key, $option) {
            return [
                'value' => $key,
                'label' => $option,
            ];
        }, array_keys($arrayOptions), $arrayOptions);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'options' => $options,
            'answers' => json_decode($this->answers, true),
            'type' => $this->type,
        ];
    }
}
