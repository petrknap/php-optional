<?php

declare(strict_types=1);

namespace PetrKnap\Optional;

/**
 * A container object which does not contain a non-null value.
 *
 * @extends Optional<never>
 */
final class None extends Optional
{
    public function __construct()
    {
        parent::__construct();
    }
}
