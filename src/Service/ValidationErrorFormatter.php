<?php

namespace App\Service;

use Symfony\Component\Validator\ConstraintViolationListInterface;

class ValidationErrorFormatter
{
    public function format(ConstraintViolationListInterface $violations): array
    {
        return array_map(fn($error) => $error->getMessage(), iterator_to_array($violations));
    }
}
