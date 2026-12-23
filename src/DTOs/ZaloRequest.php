<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ZaloRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ZaloRequest extends DTO
{
    #[Required, Items(min: 1)]
    public ZaloRequestMessages $messages;

    public DefaultMessageRequestOptions2 $options;
}
