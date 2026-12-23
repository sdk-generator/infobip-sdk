<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RcsBulkSendTemplateRequestMessages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsBulkSendTemplateRequest extends DTO
{
    #[Required]
    public RcsBulkSendTemplateRequestMessages $messages;
}
