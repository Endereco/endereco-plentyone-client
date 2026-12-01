<?php

declare(strict_types=1);

namespace EnderecoPlentyOneClient\Listeners;

use EnderecoPlentyOneClient\Enums\LogCode;
use EnderecoPlentyOneClient\Services\OrderCheckEligibility;
use EnderecoPlentyOneClient\Services\OrderQueueService;
use EnderecoPlentyOneClient\Services\PluginLogger;
use EnderecoPlentyOneClient\Services\PluginSettings;
use EnderecoPlentyOneClient\Services\StatusResolver;
use Plenty\Modules\Order\Events\OrderCreated;

/**
 * In automatic mode, every new sales order is queued on the OrderCreated
 * event - a flow action can also enqueue one, independently of this.
 *
 * An order that arrives above the start status is left alone: holding it
 * would move it back and could trigger the merchant's status-change flows
 * twice.
 */
final class MarkOrderForQueue
{
    public function __construct(
        private OrderCheckEligibility $eligibility,
        private OrderQueueService $queue,
        private PluginSettings $settings,
        private StatusResolver $statusResolver,
        private PluginLogger $logger,
    ) {
    }

    /** handle() is the method PlentyONE calls for a class listener. */
    public function handle(OrderCreated $event): void
    {
        $order = $event->getOrder();
        $orderId = $order->id;

        try {
            if (! $this->eligibility->isEligible($orderId)) {
                return;
            }

            if (! $this->settings->enqueuesAutomatically()) {
                $this->logger->info(LogCode::ORDER_SKIPPED_MANUAL_MODE, [], $orderId);

                return;
            }

            if (! $this->settings->acceptsNewOrders()) {
                $this->logger->info(LogCode::ORDER_SKIPPED_NOT_ACCEPTING, [], $orderId);

                return;
            }

            $startStatusId = $this->statusResolver->resolveStart($orderId);

            if ((float) $order->statusId > $startStatusId) {
                $this->logger->info(LogCode::ORDER_SKIPPED_STATUS_ABOVE_START, [
                    'statusId' => $order->statusId,
                    'startStatusId' => $startStatusId,
                ], $orderId);

                return;
            }

            $this->queue->enqueueFromListener($orderId, $startStatusId);
        } catch (\Throwable $exception) {
            $this->logger->exception(
                LogCode::ORDER_QUEUE_FAILED,
                $exception,
                ['trigger' => 'orderCreated'],
                $orderId
            );
        }
    }
}
