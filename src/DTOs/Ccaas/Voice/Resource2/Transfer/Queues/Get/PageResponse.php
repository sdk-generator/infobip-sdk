<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ccaas\Voice\Resource2\Transfer\Queues\Get;

use \InfobipSDK\Collections\Ccaas\Voice\Resource2\Transfer\Queues\Get\PageResponse\Elements;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class PageResponse extends DTO
{
    public Elements $elements;

    public int $total;

    #[Format('int32')]
    public int $totalPages;
}
