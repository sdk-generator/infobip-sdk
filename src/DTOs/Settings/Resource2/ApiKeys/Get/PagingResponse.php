<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Settings\Resource2\ApiKeys\Get;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class PagingResponse extends DTO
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
