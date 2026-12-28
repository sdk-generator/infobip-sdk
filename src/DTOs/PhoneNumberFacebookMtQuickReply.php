<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookMtQuickReplyContentType;
use \SDKRuntime\Models\DTO;

final class PhoneNumberFacebookMtQuickReply extends DTO
{
    public FacebookMtQuickReplyContentType $type;
}
