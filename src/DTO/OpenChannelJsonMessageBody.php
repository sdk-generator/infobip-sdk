<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\OpenChannelJsonMessageBodyJson;
use \InfobipSDK\Enums\OpenChannelMessageBodyType;
use \SDKRuntime\Models\DTO;

final class OpenChannelJsonMessageBody extends DTO
{
    public OpenChannelMessageBodyType $type;

    public OpenChannelJsonMessageBodyJson $json;
}
