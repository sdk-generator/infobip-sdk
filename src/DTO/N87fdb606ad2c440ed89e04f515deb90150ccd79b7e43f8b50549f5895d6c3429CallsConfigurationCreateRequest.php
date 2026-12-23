<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class N87fdb606ad2c440ed89e04f515deb90150ccd79b7e43f8b50549f5895d6c3429CallsConfigurationCreateRequest extends DTO
{
    #[Pattern('^[a-zA-Z0-9_-]*$'), Length(min: 1, max: 128)]
    public string $id;

    #[Length(min: 1, max: 128)]
    public string $name;
}
