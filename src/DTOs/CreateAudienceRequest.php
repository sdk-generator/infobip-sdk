<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateAudienceRequest extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public string $adAccountId;

    #[Length(min: 0, max: 1024)]
    public string $description;

    #[Required, Length(min: 1, max: 255)]
    public string $name;

    #[Required, Length(min: 1, max: 100)]
    public string $pageId;
}
