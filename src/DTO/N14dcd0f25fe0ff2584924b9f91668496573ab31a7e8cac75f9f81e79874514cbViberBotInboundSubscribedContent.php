<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotInboundContentType;
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotInboundSubscribedContent extends DTO
{
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotInboundContentType $type;

    public string $chatHostname;

    public string $messageToken;

    public int $timestamp;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotUser $user;
}
