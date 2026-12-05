<?php

declare(strict_types=1);

namespace PetrKnap\Optional;

use InvalidArgumentException;

/**
 * A container object which does contain a non-null value.
 *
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
