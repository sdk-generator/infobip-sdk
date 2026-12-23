<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Pagination extends DTO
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
