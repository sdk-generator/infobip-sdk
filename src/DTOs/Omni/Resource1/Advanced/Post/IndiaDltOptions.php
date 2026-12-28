<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Advanced\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class IndiaDltOptions extends DTO
{
    public string $contentTemplateId;

    #[Required, Length(min: 1)]
    public string $principalEntityId;

    public string $telemarketerId;
}
