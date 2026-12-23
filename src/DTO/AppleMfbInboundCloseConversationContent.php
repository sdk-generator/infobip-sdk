<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AppleMfbInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundCloseConversationContent extends DTO
{
    public AppleMfbInboundMessageContentType $type;

    public Context2 $context;
}
