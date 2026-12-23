<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2Pagination extends DTO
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
