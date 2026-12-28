<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OpenChannelJsonMessageBody\Json;
use \InfobipSDK\Enums\OpenChannelMessageBodyType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OpenChannelJsonMessageBody extends DTO
{
    public OpenChannelMessageBodyType $type;

    #[Required]
    public Json $json;
}
