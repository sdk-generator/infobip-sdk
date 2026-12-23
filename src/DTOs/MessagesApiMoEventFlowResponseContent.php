<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMoEventFlowResponseContentResponse;
use \InfobipSDK\Enums\MessagesApiMoEventContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventFlowResponseContent extends DTO
{
    #[Required]
    public MessagesApiMoEventContentType $type;

    public MessagesApiMoEventFlowResponseContentResponse $response;
}
