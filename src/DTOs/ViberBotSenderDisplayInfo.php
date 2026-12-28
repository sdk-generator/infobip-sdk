<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ViberBotSenderDisplayInfo extends DTO
{
    public string $avatarUrl;

    #[Length(min: 0, max: 28)]
    public string $name;
}
