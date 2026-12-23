<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbRequest extends DTO
{
    #[Required, Items(min: 1)]
    public AppleMfbRequestMessages $messages;

    public DefaultMessageRequestOptions3 $options;
}
