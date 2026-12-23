<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RoleType;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AdvisorRole extends DTO
{
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RoleType $type;

    public Strings $advise;
}
