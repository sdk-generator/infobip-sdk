<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ResponseEnvelopeMessageResponseMessageResponseDetails7Messages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ResponseEnvelopeMessageResponseMessageResponseDetails7 extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public ResponseEnvelopeMessageResponseMessageResponseDetails7Messages $messages;
}
