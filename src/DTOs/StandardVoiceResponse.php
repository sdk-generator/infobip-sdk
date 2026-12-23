<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StandardVoiceResponseMessages;
use \SDKRuntime\Models\DTO;

final class StandardVoiceResponse extends DTO
{
    public string $bulkId;

    public StandardVoiceResponseMessages $messages;
}
