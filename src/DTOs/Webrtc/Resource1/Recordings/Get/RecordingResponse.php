<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webrtc\Resource1\Recordings\Get;

use \InfobipSDK\DTOs\WebrtcApplication;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class RecordingResponse extends DTO
{
    #[Discriminator('type', ['WEBRTC' => WebrtcApplication::class])]
    public WebrtcApplication $application;

    public Recording $recording;
}
