<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CredentialsBody extends DTO
{
    #[Required, Pattern('[a-zA-Z0-9-]+'), Length(min: 1)]
    public string $apiId;

    #[Required, Pattern('[a-zA-Z0-9-]+'), Length(min: 1)]
    public string $key;
}
