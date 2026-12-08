<?php

declare(strict_types=1);

namespace EnderecoPlentyOneClient\Services;

use Plenty\Plugin\CachingRepository;

/**
 * Keeps two queue runs from working off the same orders at once.
 *
 * add() only sets the key if it does not exist yet, in one step, so two
 * runs starting together cannot both get the lock.
 */
final class QueueRunLock
{
    private const KEY = 'queueRunLock';

    /**
     * Above a full batch's worst case (50 orders at up to ~20 s each, about
     * 17 min), so a live run never loses its lock to the expiry.
     */
    private const EXPIRY_MINUTES = 30;

    private ?string $token = null;

    public function __construct(
        private CachingRepository $cache,
    ) {
    }

    public function acquire(): bool
    {
        $token = sprintf('%08x%08x', random_int(0, 0x7fffffff), random_int(0, 0x7fffffff));

        if (! $this->cache->add(self::KEY, $token, self::EXPIRY_MINUTES)) {
            return false;
        }

        $this->token = $token;

        return true;
    }

    public function release(): void
    {
        if ($this->token === null) {
            return;
        }

        // A different value means this lock expired and another run holds the key now.
        if ($this->cache->get(self::KEY) === $this->token) {
            $this->cache->forget(self::KEY);
        }

        $this->token = null;
    }
}
