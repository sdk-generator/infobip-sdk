<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59IndiaDltOptions extends DTO
{
    public string $contentTemplateId;

    #[Required, Length(min: 1)]
    public string $principalEntityId;

    public string $telemarketerId;
}
