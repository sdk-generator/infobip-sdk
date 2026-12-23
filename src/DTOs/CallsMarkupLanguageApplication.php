<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallsMarkupLanguageApplicationType;
use \SDKRuntime\Models\DTO;

final class CallsMarkupLanguageApplication extends DTO
{
    public string $callId;

    public string $dialogId;

    public string $endTime;

    public string $markupRecordingId;

    public string $markupUrl;

    public string $startTime;

    public CallsMarkupLanguageApplicationType $type;
}
