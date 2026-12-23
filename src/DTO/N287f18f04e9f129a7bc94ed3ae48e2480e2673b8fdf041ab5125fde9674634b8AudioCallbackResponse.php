<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8AudioCallbackResponse extends DTO
{
    #[Required]
    public string $command;

    public string $fileId;

    public string $fileUrl;
}
