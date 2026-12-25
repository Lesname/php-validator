<?php

declare(strict_types=1);

namespace LesValidator\ValidateResult;

use Override;
use NoDiscard;

/**
 * @psalm-immutable
 */
final class ValidValidateResult implements ValidateResult
{
    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function isValid(): bool
    {
        return true;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function jsonSerialize(): mixed
    {
        return null;
    }
}
