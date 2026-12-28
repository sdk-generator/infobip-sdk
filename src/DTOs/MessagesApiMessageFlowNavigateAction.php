<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageFlowActionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageFlowNavigateAction extends DTO
{
    #[Required]
    public MessagesApiMessageFlowActionType $type;

    #[Required]
    public MessagesApiMessageFlowActionPayload $payload;
}
