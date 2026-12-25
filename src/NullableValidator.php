<?php

declare(strict_types=1);

namespace LesValidator;

use Override;
use NoDiscard;
use LesValidator\ValidateResult\ValidateResult;
use LesValidator\ValidateResult\ValidValidateResult;

final class NullableValidator implements Validator
{
    /**
     * @psalm-mutation-free
     */
    public function __construct(public readonly Validator $subValidator)
    {}

    #[Override]
    #[NoDiscard]
    public function validate(mixed $input): ValidateResult
    {
        if ($input === null) {
            return new ValidValidateResult();
        }

        return $this->subValidator->validate($input);
    }
}
