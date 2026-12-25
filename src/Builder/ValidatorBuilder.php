<?php

declare(strict_types=1);

namespace LesValidator\Builder;

use NoDiscard;
use LesValidator\Validator;

/**
 * @todo move this to own package
 *
 * @psalm-mutable
 */
interface ValidatorBuilder
{
    /**
     * @psalm-impure
     */
    #[NoDiscard]
    public function build(): Validator;
}
