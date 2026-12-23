<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11IndiaDltOptions extends DTO
{
    public string $contentTemplateId;

    #[Required, Length(min: 1)]
    public string $principalEntityId;

    public string $telemarketerId;
}
