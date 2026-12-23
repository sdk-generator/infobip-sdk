<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SendToReports;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class Capture extends DTO
{
    #[Format('int32')]
    public int $actionId;

    public bool $beep;

    #[Required]
    public string $capture;

    public DtmfOptions $dtmfOptions;

    public SendToReports $sendToReports;

    #[Required]
    public SpeechOptions $speechOptions;

    #[Required, Format('int32'), Range(min: 1, max: 30)]
    public int $timeout;
}
