<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7AudioListItem extends DTO
{
    #[Required]
    public string $audioId;

    #[Required]
    public string $createdAt;

    #[Required]
    public string $name;

    #[Required]
    public int $size;
}
