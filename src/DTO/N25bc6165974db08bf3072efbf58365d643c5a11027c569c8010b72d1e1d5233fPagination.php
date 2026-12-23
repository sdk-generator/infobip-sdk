<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fPagination extends DTO
{
    #[ResponseOnly]
    public int $limit;

    #[ResponseOnly]
    public string $orderBy;

    #[ResponseOnly]
    public int $page;

    #[ResponseOnly]
    public int $totalItems;
}
