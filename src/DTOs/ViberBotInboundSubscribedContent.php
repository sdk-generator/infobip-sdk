<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotInboundContentType;
use \SDKRuntime\Models\DTO;

final class ViberBotInboundSubscribedContent extends DTO
{
    public ViberBotInboundContentType $type;

    public string $chatHostname;

    public string $messageToken;

    public int $timestamp;

    public ViberBotUser $user;
}
