<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AudioListResponseResults;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class AudioListResponse extends DTO
{
    #[Required]
    public bool $hasNext;

    #[Required, Format('int32')]
    public int $page;

    #[Required]
    public AudioListResponseResults $results;

    #[Required, Format('int32')]
    public int $size;
}
