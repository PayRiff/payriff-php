<?php

declare(strict_types=1);

namespace Payriff;

use Payriff\Internal\Transport;
use Payriff\Service\CardsService;
use Payriff\Service\InvoicesService;
use Payriff\Service\OrdersService;
use Payriff\Service\PaymentsService;
use Payriff\Service\PayoutsService;
use Payriff\Service\TransactionsService;

final class Payriff
{
    public const VERSION = '0.3.0';

    public readonly OrdersService $orders;
    public readonly PaymentsService $payments;
    public readonly CardsService $cards;
    public readonly TransactionsService $transactions;
    public readonly PayoutsService $payouts;
    public readonly InvoicesService $invoices;

    public function __construct(
        ?string $secretKey = null,
        ?string $merchantId = null,
        float $timeout = 60.0,
        float $connectTimeout = 10.0,
        ?string $baseUrl = null,
        Region $region = Region::AZERBAIJAN,
        ?string $appKey = null,
    ) {
        if ($appKey !== null) {
            trigger_error('appKey is deprecated; use secretKey', E_USER_DEPRECATED);
            $secretKey ??= $appKey;
        }
        if ($secretKey === null || trim($secretKey) === '') {
            throw new \InvalidArgumentException('secretKey is required');
        }
        if ($timeout <= 0 || $connectTimeout <= 0) {
            throw new \InvalidArgumentException('timeouts must be positive numbers of seconds');
        }
        $transport = new Transport($baseUrl ?? $region->baseUrl(), $secretKey, $merchantId, $timeout, $connectTimeout);
        $currency = $region->currency();
        $this->orders = new OrdersService($transport, $currency);
        $this->payments = new PaymentsService($transport, $currency);
        $this->cards = new CardsService($transport);
        $this->transactions = new TransactionsService($transport);
        $this->payouts = new PayoutsService($transport);
        $this->invoices = new InvoicesService($transport, $currency);
    }
}