<?php

declare(strict_types=1);

namespace Emeq\ExactApi\Http\Request\Read;

use Emeq\ExactApi\Http\Request\BaseRequest;
use Saloon\Enums\Method;

/**
 * Openstaande posten aan debiteurenkant — `GET cashflow/Receivables` (division-relatief).
 *
 * Elke rij is een betalingstermijn met `Status` (20 open, 30 geselecteerd, 40 verwerkt, 50 afgeletterd) en `IsFullyPaid`. Scope: Financial receivables.
 */
final class GetReceivables extends BaseRequest
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, scalar|null>  $queryParams
     */
    public function __construct(private readonly array $queryParams = [])
    {
    }

    public function resolveEndpoint(): string
    {
        return '/cashflow/Receivables';
    }

    /**
     * @return array<string, scalar|null>
     */
    protected function defaultQuery(): array
    {
        return $this->queryParams;
    }
}
