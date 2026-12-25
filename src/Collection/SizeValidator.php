<?php

declare(strict_types=1);

namespace LesValidator\Collection;

use Override;
use NoDiscard;
use LesValidator\ValidateResult\ErrorValidateResult;
use LesValidator\ValidateResult\ValidateResult;
use LesValidator\ValidateResult\ValidValidateResult;
use LesValidator\Validator;
use LesValidator\ValidateResult\Collection\SelfValidateResult;

final class SizeValidator implements Validator
{
    /**
     * @psalm-mutation-free
     */
    public function __construct(public readonly ?int $minSize, public readonly ?int $maxSize)
    {}

    /**
     * @psalm-mutation-free
     */
    #[Override]
    #[NoDiscard]
    public function validate(mixed $input): ValidateResult
    {
        assert(is_array($input));

        $size = count($input);

        if ($this->minSize !== null && $size < $this->minSize) {
            return new SelfValidateResult(
                new ErrorValidateResult('collection.tooFew', ['counted' => $size, 'min' => $this->minSize])
            );
        }

        if ($this->maxSize !== null && $size > $this->maxSize) {
            return new SelfValidateResult(
                new ErrorValidateResult('collection.tooMany', ['counted' => $size, 'max' => $this->maxSize]),
            );
        }

        return new ValidValidateResult();
    }
}
