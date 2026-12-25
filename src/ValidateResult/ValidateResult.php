<?php

declare(strict_types=1);

namespace LesValidator\ValidateResult;

use NoDiscard;
use JsonSerializable;

/**
 * @psalm-immutable
 */
interface ValidateResult extends JsonSerializable
{
    /**
     * @psalm-mutation-free
     */
    #[NoDiscard]
    public function isValid(): bool;
}
