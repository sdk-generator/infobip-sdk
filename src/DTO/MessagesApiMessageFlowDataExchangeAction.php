<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiMessageFlowActionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageFlowDataExchangeAction extends DTO
{
    #[Required]
    public MessagesApiMessageFlowActionType $type;
}
