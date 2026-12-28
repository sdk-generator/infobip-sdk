<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Certificates\Get;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class PageInfo extends DTO
{
    #[Required, Format('int32')]
    public int $page;

    #[Required, Format('int32')]
    public int $size;

    #[Required, Format('int32')]
    public int $totalPages;

    #[Required]
    public int $totalResults;
}
