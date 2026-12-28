<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ViberBot\Resource1\Messages\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class IndiaDltOptions extends DTO
{
    public string $contentTemplateId;

    #[Required]
    public string $principalEntityId;

    public string $telemarketerId;
}
