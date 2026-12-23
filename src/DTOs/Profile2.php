<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Profile2 extends DTO
{
    public string $profileId;

    public Security2 $security;
}
