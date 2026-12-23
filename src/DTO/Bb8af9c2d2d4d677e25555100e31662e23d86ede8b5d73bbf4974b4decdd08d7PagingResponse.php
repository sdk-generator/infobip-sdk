<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7PagingResponse extends DTO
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
