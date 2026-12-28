<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ZaloMessageArray;
use \InfobipSDK\DTOs\Zalo\Resource2\Messages\Post\DefaultMessageRequestOptions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ZaloRequest extends DTO
{
    #[Required, Length(min: 1)]
    public ZaloMessageArray $messages;

    public DefaultMessageRequestOptions $options;
}
