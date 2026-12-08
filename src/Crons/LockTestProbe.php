<?php

declare(strict_types=1);

namespace EnderecoPlentyOneClient\Crons;

use EnderecoPlentyOneClient\Services\PluginLogger;
use EnderecoPlentyOneClient\Services\QueueRunLock;
use Plenty\Modules\Cron\Contracts\CronHandler;

/**
 * TEST3: takes the queue lock and ends without releasing it, like an aborted
 * run. ProcessAddressQueue has to log queueRunLocked until the lock expires.
 */
final class LockTestProbe extends CronHandler
{
    public function __construct(
        private QueueRunLock $lock,
        private PluginLogger $logger,
    ) {
    }

    public function handle(): void
    {
        $this->logger->report('log.test3ProbeEntered', ['time' => date('H:i:s')]);

        try {
            if (! $this->lock->acquire()) {
                $this->logger->report('log.test3ProbeRefused', ['time' => date('H:i:s')]);

                return;
            }

            // No release() on purpose: the lock must go away by expiry alone.
            $this->logger->report('log.test3ProbeAbandoned', ['time' => date('H:i:s')]);
        } catch (\Throwable $exception) {
            $this->logger->report('log.test3ProbeFailed', ['reason' => $exception->getMessage()]);
        }
    }
}
