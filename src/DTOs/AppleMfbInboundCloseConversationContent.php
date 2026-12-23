<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbInboundCloseConversationContentType;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundCloseConversationContent extends DTO
{
    public AppleMfbInboundCloseConversationContentType $type;

    public Context2 $context;
}
