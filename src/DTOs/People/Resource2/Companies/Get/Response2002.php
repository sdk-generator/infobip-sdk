<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Get;

use \InfobipSDK\Collections\CompaniesResponseCompanies;
use \SDKRuntime\Attributes\{Format, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    public CompaniesResponseCompanies $companies;

    #[Format('int32')]
    public int $limit;

    public string $orderBy;

    #[Format('int32')]
    public int $page;

    #[ResponseOnly]
    public int $totalCount;
}
