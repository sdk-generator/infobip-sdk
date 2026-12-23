<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PegasusSipTrunkType;
use \SDKRuntime\Models\DTO;

final class N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkRegisteredResetPasswordResponse extends DTO
{
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PegasusSipTrunkType $type;

    public string $password;

    public string $username;
}
