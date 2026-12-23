<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageResponse2Elements;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class PageResponse2 extends DTO
{
    public PageResponse2Elements $elements;

    public int $total;

    #[Format('int32')]
    public int $totalPages;
}
