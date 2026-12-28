<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Viber\Resource1\Senders\BySender\Templates\Get;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class Paging extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $page;

    #[Required, Format('int32'), Range(min: 1)]
    public int $size;

    #[Required, Format('int32'), Range(min: 0)]
    public int $totalPages;

    #[Required, Range(min: 0)]
    public int $totalResults;
}
