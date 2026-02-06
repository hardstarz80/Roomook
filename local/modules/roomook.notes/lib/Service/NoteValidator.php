<?php

namespace Roomook\Notes\Service;

final class NoteValidator
{
    /**
     * @return array{0:string,1:string,2:array<string,string>}
     */
    public static function validate(array $fields): array
    {
        $errors = [];

        $title = trim((string)($fields['title'] ?? ''));
        $content = trim((string)($fields['content'] ?? ''));

        if ($title === '') {
            $errors['title'] = 'required';
        } elseif (mb_strlen($title) > 255) {
            $errors['title'] = 'max_255';
        }

        if ($content === '') {
            $errors['content'] = 'required';
        } elseif (mb_strlen($content) > 5000) {
            $errors['content'] = 'max_5000';
        }

        return [$title, $content, $errors];
    }
}
