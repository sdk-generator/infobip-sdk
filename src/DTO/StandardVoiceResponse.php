<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StandardVoiceResponseMessages;
use \SDKRuntime\Models\DTO;

final class StandardVoiceResponse extends DTO
{
    public string $bulkId;

    public StandardVoiceResponseMessages $messages;
}
