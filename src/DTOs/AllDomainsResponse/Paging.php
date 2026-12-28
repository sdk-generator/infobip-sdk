<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AllDomainsResponse;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Paging extends DTO
{
    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $size;

    #[Format('int32')]
    public int $totalPages;

    #[Format('int32')]
    public int $totalResults;
}
