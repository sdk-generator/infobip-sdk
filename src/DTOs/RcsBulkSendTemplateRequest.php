<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsSendTemplateRequestArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsBulkSendTemplateRequest extends DTO
{
    #[Required]
    public RcsSendTemplateRequestArray $messages;
}
