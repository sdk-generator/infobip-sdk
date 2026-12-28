<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplate extends DTO
{
    public string $groupKey;

    public string $language;

    public string $referenceId;

    #[Required, Length(min: 1)]
    public string $templateName;
}
