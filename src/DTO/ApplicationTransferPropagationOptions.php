<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApplicationTransferPropagationOptions extends DTO
{
    public RecordingTransferOptions $recordingTransferOptions;
}
