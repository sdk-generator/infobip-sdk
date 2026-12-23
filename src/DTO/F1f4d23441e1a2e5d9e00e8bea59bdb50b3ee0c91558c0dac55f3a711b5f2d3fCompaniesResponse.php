<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F1f4d23441e1a2e5d9e00e8bea59bdb50b3ee0c91558c0dac55f3a711b5f2d3fCompaniesResponseCompanies;
use \SDKRuntime\Attributes\{Format, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class F1f4d23441e1a2e5d9e00e8bea59bdb50b3ee0c91558c0dac55f3a711b5f2d3fCompaniesResponse extends DTO
{
    public F1f4d23441e1a2e5d9e00e8bea59bdb50b3ee0c91558c0dac55f3a711b5f2d3fCompaniesResponseCompanies $companies;

    #[Format('int32')]
    public int $limit;

    public string $orderBy;

    #[Format('int32')]
    public int $page;

    #[ResponseOnly]
    public int $totalCount;
}
