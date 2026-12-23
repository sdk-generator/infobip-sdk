<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\FacebookMtQuickReplyContentType;
use \SDKRuntime\Models\DTO;

final class PhoneNumberFacebookMtQuickReply extends DTO
{
    public FacebookMtQuickReplyContentType $type;
}
