<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ViberRequest extends DTO
{
    #[Required, Items(min: 1)]
    public ViberRequestMessages $messages;

    public DefaultMessageRequestOptions4 $options;
}
