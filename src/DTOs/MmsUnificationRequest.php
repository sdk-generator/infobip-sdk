<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsUnificationRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MmsUnificationRequest extends DTO
{
    #[Required, Items(min: 1)]
    public MmsUnificationRequestMessages $messages;

    public DefaultMessageRequestOptions5 $options;
}
