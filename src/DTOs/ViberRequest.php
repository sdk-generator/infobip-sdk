<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberMessageArray;
use \InfobipSDK\DTOs\Viber\Resource2\Messages\Post\DefaultMessageRequestOptions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberRequest extends DTO
{
    #[Required, Length(min: 1)]
    public ViberMessageArray $messages;

    public DefaultMessageRequestOptions $options;
}
