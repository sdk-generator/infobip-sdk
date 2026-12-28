<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoBrandMessages;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateTemplateResponse extends DTO
{
    #[Required]
    public string $templateCode;
}
