<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FacebookRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class FacebookRequest extends DTO
{
    #[Required, Items(min: 1)]
    public FacebookRequestMessages $messages;

    public FacebookMessageRequestOptions $options;
}
