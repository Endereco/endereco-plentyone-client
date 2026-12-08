<?php

declare(strict_types=1);

namespace EnderecoPlentyOneClient\Crons;

use EnderecoPlentyOneClient\Enums\LogCode;
use EnderecoPlentyOneClient\Enums\ProcessState;
use EnderecoPlentyOneClient\Services\OrderCheckService;
use EnderecoPlentyOneClient\Services\PluginLogger;
use EnderecoPlentyOneClient\Services\PluginSettings;
use EnderecoPlentyOneClient\Services\QueueBatch;
use EnderecoPlentyOneClient\Services\QueueIndexReader;
use EnderecoPlentyOneClient\Services\QueueRowRelease;
use Plenty\Modules\Cron\Contracts\CronHandler;

/**
 * Works off the address validation queue on PlentyONE's 15-minute cron.
 *
 * Each order runs in its own try/catch, so one bad order does not cost the
 * batch; run() itself is wrapped too, so a batch-query failure ends up in
 * the log instead of a silent cron death.
 *
 * Respects PluginSettings::processesQueue() - see there for what STOPPED
 * and DRAINING mean for this cron.
 */
final class ProcessAddressQueue extends CronHandler
{
    /** Maximum orders per run. */
    private const BATCH_SIZE = 50;

    /** Upper bound so one run cannot run unbounded while stopped. */
    private const RELEASE_LIMIT = 500;

    public function __construct(
        private QueueBatch $batch,
        private QueueIndexReader $indexReader,
        private OrderCheckService $checkService,
        private PluginSettings $settings,
        private QueueRowRelease $rowRelease,
        private PluginLogger $logger,
    ) {
    }

    /** handle() is the method PlentyONE calls on a cron handler. */
    public function handle(): void
    {
        // TEST1: an overlapping start would log HandleEntered during the sleep
        $this->logger->report('log.test1HandleEntered', ['time' => date('H:i:s')]);

        try {
            $this->logger->report('log.test1SleepStart', ['time' => date('H:i:s')]);
            sleep(1200);
            $this->logger->report('log.test1SleepEnd', ['time' => date('H:i:s')]);

            $this->run();
        } catch (\Throwable $exception) {
            $this->logger->exception(LogCode::QUEUE_RUN_FAILED, $exception);
        }
    }

    private function run(): void
    {
        if (! $this->settings->processesQueue()) {
            $this->releaseAll();

            return;
        }

        $orderIds = $this->batch->pending(self::BATCH_SIZE);

        if ($orderIds === []) {
            $this->logger->info(LogCode::QUEUE_EMPTY);

            return;
        }

        foreach ($orderIds as $orderId) {
            $this->checkOne($orderId);
        }

        $this->logger->info(LogCode::QUEUE_RUN_FINISHED, [
            'orders processed' => count($orderIds),
        ]);

        if ($this->indexReader->count(ProcessState::ENQUEUED) === 0) {
            $this->logger->info(LogCode::QUEUE_EMPTY);
        }
    }

    private function releaseAll(): void
    {
        $orderIds = $this->batch->pending(self::RELEASE_LIMIT);

        foreach ($orderIds as $orderId) {
            $this->rowRelease->release($orderId);
            $this->logger->info(LogCode::QUEUE_ENTRY_RELEASED_STOPPED, [], $orderId);
        }

        $this->logger->info(LogCode::QUEUE_STOPPED, [
            'orders released' => count($orderIds),
        ]);
    }

    private function checkOne(int $orderId): void
    {
        try {
            $this->checkService->process($orderId);
        } catch (\Throwable $exception) {
            $this->logger->exception(
                LogCode::API_CALL_FAILED,
                $exception,
                [],
                $orderId
            );
        }
    }
}
