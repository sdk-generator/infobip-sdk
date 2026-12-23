<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class RecordingResponse2 extends DTO
{
    #[Discriminator('type', ['CALL_LINK' => CallLinkApplication::class]), Required]
    public CallLinkApplication $application;

    #[Required]
    public Recording $recording;
}
