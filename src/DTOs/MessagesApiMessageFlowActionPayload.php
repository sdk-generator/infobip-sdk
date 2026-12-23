<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageFlowActionPayloadData;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageFlowActionPayload extends DTO
{
    public MessagesApiMessageFlowActionPayloadData $data;

    #[Required, Length(min: 1)]
    public string $screen;
}
