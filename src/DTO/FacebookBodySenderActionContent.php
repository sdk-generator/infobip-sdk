<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{FacebookBodyContentType, SenderAction};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FacebookBodySenderActionContent extends DTO
{
    #[Required]
    public FacebookBodyContentType $type;

    public SenderAction $senderAction;
}
