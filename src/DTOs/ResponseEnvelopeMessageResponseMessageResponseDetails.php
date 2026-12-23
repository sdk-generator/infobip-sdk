<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ResponseEnvelopeMessageResponseMessageResponseDetailsMessages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseEnvelopeMessageResponseMessageResponseDetails extends DTO
{
    public string $bulkId;

    #[Required]
    public ResponseEnvelopeMessageResponseMessageResponseDetailsMessages $messages;
}
