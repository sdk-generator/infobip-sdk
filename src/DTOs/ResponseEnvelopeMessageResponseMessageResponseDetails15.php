<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ResponseEnvelopeMessageResponseMessageResponseDetails15Messages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ResponseEnvelopeMessageResponseMessageResponseDetails15 extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public ResponseEnvelopeMessageResponseMessageResponseDetails15Messages $messages;
}
