<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class PagingResponse2 extends DTO
{
    public string $orderBy;

    public string $orderDirection;

    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $pageSize;

    public int $totalCount;

    #[Format('int32')]
    public int $totalPages;
}
