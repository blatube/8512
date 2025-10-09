<?php

namespace App\Services;

use App\Models\InformaticsTestQuestion;
use App\Repositories\InformaticsTestCategoryRepository;
use App\Repositories\InformaticsTestQuestionRepository;

class InformaticsTestService
{
    protected InformaticsTestQuestionRepository $informaticsTestQuestionRepository;
    protected InformaticsTestCategoryRepository $informaticsTestCategoryRepository;

    public function __construct(InformaticsTestQuestionRepository $informaticsTestQuestionRepository,
    InformaticsTestCategoryRepository $informaticsTestCategoryRepository
    )
    {
        $this->informaticsTestQuestionRepository = $informaticsTestQuestionRepository;
        $this->informaticsTestCategoryRepository = $informaticsTestCategoryRepository;
    }
    public function getByCategoryId(array $categoryIds)
    {
       return $this->informaticsTestQuestionRepository->getByCategoryId($categoryIds);
    }

    public function getCategoriesWithCounter()
    {
        return $this->informaticsTestCategoryRepository->getWithCounters();
    }

    public function getCategories()
    {
        return $this->informaticsTestCategoryRepository->getCategories();
    }

    public function addQuestion(int $categoryId, string $questions)
    {
        $questions = json_decode($questions, true);

        foreach ($questions as $question) {
            $questionExists = $this->informaticsTestQuestionRepository->getByTitle($question["title"]);

            if ($questionExists) {
                continue;
            }

            try {
                $this->informaticsTestQuestionRepository->create($categoryId, $question);
            } catch (\Exception $e) {
                // ...
            }

        }

        return true;
    }

    public function findByTitleContaining(string $query)
    {
        return $this->informaticsTestQuestionRepository->findByTitleContaining($query);
    }

    private function replaceMixedLetters($text) {
        // Разбиваем текст на слова и пробелы
        $words = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        $result = [];

        foreach ($words as $word) {
            // Если это не слово (пробелы, знаки препинания), оставляем как есть
            if (preg_match('/^\s+$|^\W+$/u', $word)) {
                $result[] = $word;
                continue;
            }

            // Проверяем, содержит ли слово как русские, так и английские буквы
            $hasRussian = preg_match('/[а-яА-Я]/u', $word);
            $hasEnglish = preg_match('/[a-zA-Z]/', $word);

            if ($hasRussian && $hasEnglish) {
                // Заменяем английские буквы на русские в смешанных словах
                $replacements = [
                    'a' => 'а', 'A' => 'А',
                    'c' => 'с', 'C' => 'С',
                    'e' => 'е', 'E' => 'Е',
                    'o' => 'о', 'O' => 'О',
                    'p' => 'р', 'P' => 'Р',
                    'y' => 'у', 'Y' => 'У',
                    'x' => 'х', 'X' => 'Х',
                    'B' => 'В',
                    'H' => 'Н',
                    'K' => 'К',
                    'M' => 'М',
                    'T' => 'Т'
                ];

                $result[] = strtr($word, $replacements);
            } else {
                // Оставляем чисто русские или чисто английские слова без изменений
                $result[] = $word;
            }
        }

        return implode('', $result);
    }
}
