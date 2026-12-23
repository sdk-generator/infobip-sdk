<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"size":{"exclusiveMinimum":0}}}')]
final class PagingInfo extends DTO
{
    #[Range(min: 0)]
    public int $page;

    #[Range(max: 100)]
    public int $size;

    #[Required]
    public int $totalPages;

    #[Required]
    public int $totalResults;
}
