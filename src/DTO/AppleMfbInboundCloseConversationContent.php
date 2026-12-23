<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type16;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundCloseConversationContent extends DTO
{
    public Type16 $type;

    public Context2 $context;
}
