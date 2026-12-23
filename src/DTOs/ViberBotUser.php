<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ViberBotUser extends DTO
{
    public string $apiVersion;

    public string $avatar;

    public string $country;

    public string $id;

    public string $language;

    public string $name;
}
