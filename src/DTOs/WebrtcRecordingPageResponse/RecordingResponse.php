<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WebrtcRecordingPageResponse;

use \InfobipSDK\DTOs\WebrtcApplication;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class RecordingResponse extends DTO
{
    #[Discriminator('type', ['WEBRTC' => WebrtcApplication::class])]
    public WebrtcApplication $application;

    public Recording $recording;
}
