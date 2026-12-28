<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsUnificationMessageArray;
use \InfobipSDK\DTOs\MmsUnificationRequest\DefaultMessageRequestOptions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsUnificationRequest extends DTO
{
    #[Required, Length(min: 1)]
    public MmsUnificationMessageArray $messages;

    public DefaultMessageRequestOptions $options;
}
