<?php

declare(strict_types=1);

namespace PetrKnap\Optional\Some;

use InvalidArgumentException;

/**
 * @template-covariant T of mixed type of non-null value
 *
 * @extends Optional<T>
 */
final class Some extends Optional
{
    /**
     * @param T $value
     *
     * @throws InvalidArgumentException
     */
    public function __construct(mixed $value)
    {
        parent::__construct($value);
    }
}
