<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioListResponseResults;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioListResponse extends DTO
{
    #[Required]
    public bool $hasNext;

    #[Required, Format('int32')]
    public int $page;

    #[Required]
    public C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioListResponseResults $results;

    #[Required, Format('int32')]
    public int $size;
}
