<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ResponseEnvelopeMessageResponseMessageResponseDetails10Messages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseEnvelopeMessageResponseMessageResponseDetails10 extends DTO
{
    public string $bulkId;

    #[Required]
    public ResponseEnvelopeMessageResponseMessageResponseDetails10Messages $messages;
}
