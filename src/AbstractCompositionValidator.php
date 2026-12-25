<?php

declare(strict_types=1);

namespace LesValidator;

use Override;
use NoDiscard;
use LesValidator\ValidateResult\ValidateResult;

abstract class AbstractCompositionValidator implements Validator
{
    /**
     * @psalm-impure
     */
    #[Override]
    #[NoDiscard]
    public function validate(mixed $input): ValidateResult
    {
        return $this
            ->composeValidator()
            ->validate($input);
    }

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    abstract protected function composeValidator(): Validator;
}
