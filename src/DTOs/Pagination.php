<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Pagination extends DTO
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
