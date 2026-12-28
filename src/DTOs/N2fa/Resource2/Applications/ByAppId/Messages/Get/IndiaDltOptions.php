<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Messages\Get;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class IndiaDltOptions extends DTO
{
    #[Length(min: 0, max: 30)]
    public string $contentTemplateId;

    #[Length(min: 0, max: 30)]
    public string $principalEntityId;

    #[Length(min: 0, max: 255)]
    public string $teleMarketerId;
}
