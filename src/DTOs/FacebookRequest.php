<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FacebookMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FacebookRequest extends DTO
{
    #[Required, Length(min: 1)]
    public FacebookMessageArray $messages;

    public FacebookMessageRequestOptions $options;
}
