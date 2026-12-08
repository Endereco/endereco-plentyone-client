<?php

declare(strict_types=1);

namespace EnderecoPlentyOneClient\Crons;

use EnderecoPlentyOneClient\Services\PluginLogger;
use EnderecoPlentyOneClient\Services\QueueRunLock;
use Plenty\Modules\Cron\Contracts\CronHandler;

/**
 * TEST2: holds the queue lock for 18 minutes from a cron with its own
 * interval, so at least one 15-minute tick of ProcessAddressQueue has to
 * log queueRunLocked meanwhile.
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
        $this->logger->report('log.test2ProbeEntered', ['time' => date('H:i:s')]);

        try {
            if (! $this->lock->acquire()) {
                $this->logger->report('log.test2ProbeRefused', ['time' => date('H:i:s')]);

                return;
            }

            try {
                $this->logger->report('log.test2ProbeHolding', ['time' => date('H:i:s')]);
                sleep(1080);
            } finally {
                $this->lock->release();
                $this->logger->report('log.test2ProbeReleased', ['time' => date('H:i:s')]);
            }
        } catch (\Throwable $exception) {
            $this->logger->report('log.test2ProbeFailed', ['reason' => $exception->getMessage()]);
        }
    }
}
