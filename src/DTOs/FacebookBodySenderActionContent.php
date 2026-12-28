<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{FacebookBodyContentType, SenderAction};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FacebookBodySenderActionContent extends DTO
{
    #[Required]
    public FacebookBodyContentType $type;

    #[Required]
    public SenderAction $senderAction;
}
