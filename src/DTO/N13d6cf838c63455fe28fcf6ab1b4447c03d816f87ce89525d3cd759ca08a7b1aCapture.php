<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aSendToReports;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCapture extends DTO
{
    #[Format('int32')]
    public int $actionId;

    public bool $beep;

    #[Required]
    public string $capture;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aDtmfOptions $dtmfOptions;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aSendToReports $sendToReports;

    #[Required]
    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aSpeechOptions $speechOptions;

    #[Required, Format('int32'), Range(min: 1, max: 30)]
    public int $timeout;
}
