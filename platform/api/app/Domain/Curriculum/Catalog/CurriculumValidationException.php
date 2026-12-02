<?php

namespace App\Domain\Curriculum\Catalog;

use RuntimeException;

final class CurriculumValidationException extends RuntimeException
{
    public function __construct(public readonly array $errors)
    {
        parent::__construct('The canonical curriculum catalog contains '.count($errors).' validation error(s).');
    }
}
