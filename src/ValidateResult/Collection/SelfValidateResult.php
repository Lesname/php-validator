<?php

declare(strict_types=1);

namespace LesValidator\ValidateResult\Collection;

use Override;
use NoDiscard;
use LesValidator\ValidateResult\ValidateResult;

/**
 * @psalm-immutable
 */
final class SelfValidateResult implements ValidateResult
{
    public function __construct(public readonly ValidateResult $self)
    {}

    #[Override]
    #[NoDiscard]
    public function isValid(): bool
    {
        return $this->self->isValid();
    }

    /**
     * @return array<mixed>
     */
    #[Override]
    #[NoDiscard]
    public function jsonSerialize(): array
    {
        return ['self' => $this->self];
    }
}
