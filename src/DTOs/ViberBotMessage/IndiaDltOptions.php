<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ViberBotMessage;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class IndiaDltOptions extends DTO
{
    public string $contentTemplateId;

    #[Required]
    public string $principalEntityId;

    public string $telemarketerId;
}
