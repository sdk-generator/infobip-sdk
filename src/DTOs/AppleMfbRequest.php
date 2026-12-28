<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbMessageArray;
use \InfobipSDK\DTOs\AppleMfb\Resource1\Messages\Post\DefaultMessageRequestOptions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbRequest extends DTO
{
    #[Required, Length(min: 1)]
    public AppleMfbMessageArray $messages;

    public DefaultMessageRequestOptions $options;
}
