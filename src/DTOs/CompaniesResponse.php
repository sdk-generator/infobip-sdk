<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IamCompanyV2Array;
use \SDKRuntime\Attributes\{Format, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class CompaniesResponse extends DTO
{
    public IamCompanyV2Array $companies;

    #[Format('int32')]
    public int $limit;

    public string $orderBy;

    #[Format('int32')]
    public int $page;

    #[ResponseOnly]
    public int $totalCount;
}
