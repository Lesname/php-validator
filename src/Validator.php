<?php

declare(strict_types=1);

namespace LesValidator;

use NoDiscard;
use LesValidator\ValidateResult\ValidateResult;

/**
 * @psalm-mutable
 */
interface Validator
{
    /**
     * @psalm-impure
     */
    #[NoDiscard]
    public function validate(mixed $input): ValidateResult;
}
