<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ApplicationTransferPropagationOptions extends DTO
{
    public RecordingTransferOptions $recordingTransferOptions;
}
