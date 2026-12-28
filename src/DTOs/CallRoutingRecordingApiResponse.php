<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallRoutingRecordingApiResponse extends DTO
{
    #[Required]
    public CallRoutingApplication $application;

    #[Required]
    public RecordingMetadata $recording;
}
