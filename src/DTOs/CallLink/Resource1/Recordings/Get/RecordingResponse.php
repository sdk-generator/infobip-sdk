<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallLink\Resource1\Recordings\Get;

use \InfobipSDK\DTOs\CallLinkApplication;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class RecordingResponse extends DTO
{
    #[Discriminator('type', ['CALL_LINK' => CallLinkApplication::class]), Required]
    public CallLinkApplication $application;

    #[Required]
    public Recording $recording;
}
