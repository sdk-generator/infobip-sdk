<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ccaas\Voice;

use \InfobipSDK\Collections\Ccaas\Voice\PageResponse\Elements;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class PageResponse extends DTO
{
    public Elements $elements;

    public int $total;

    #[Format('int32')]
    public int $totalPages;
}
