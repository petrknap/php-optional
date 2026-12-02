<?php

declare(strict_types=1);

namespace PetrKnap\Optional\Some;

/**
 * @extends Optional<never>
 */
final class None extends Optional
{
    public function __construct()
    {
        parent::__construct();
    }
}
