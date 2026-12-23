<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"size":{"exclusiveMinimum":0}}}')]
final class N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719PagingInfo extends DTO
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
