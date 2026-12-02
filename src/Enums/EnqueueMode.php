<?php

declare(strict_types=1);

namespace EnderecoPlentyOneClient\Enums;

/**
 * When an order enters the address validation queue.
 *
 * MANUAL is the default: the merchant decides by wiring a flow action of this
 * plugin into a flow of their own. AUTOMATIC queues every new sales order
 * right away.
 */
final class EnqueueMode
{
    public const AUTOMATIC = 'automatic';

    public const MANUAL = 'manual';
}
