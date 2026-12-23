<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ResponseEnvelopeMessageResponseMessageResponseDetails3Messages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ResponseEnvelopeMessageResponseMessageResponseDetails3 extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public ResponseEnvelopeMessageResponseMessageResponseDetails3Messages $messages;
}
