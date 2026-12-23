<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\ResponseEnvelopeMessageResponseMessageResponseDetailsMessages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseEnvelopeMessageResponseMessageResponseDetails extends DTO
{
    public string $bulkId;

    #[Required]
    public ResponseEnvelopeMessageResponseMessageResponseDetailsMessages $messages;
}
