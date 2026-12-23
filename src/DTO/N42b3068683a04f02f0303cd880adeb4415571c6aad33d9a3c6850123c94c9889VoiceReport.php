<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N42b3068683a04f02f0303cd880adeb4415571c6aad33d9a3c6850123c94c9889VoiceReport extends DTO
{
    public string $answerTime;

    public string $bulkId;

    public string $callbackData;

    public string $doneAt;

    public string $dtmfCodes;

    public string $dtmfCodesAsJson;

    #[Format('int32')]
    public int $duration;

    public string $endTime;

    public A22294a21e0a6f95f3711ca1f29de62bd2ce6d8bf890b9e41dadab263638faafError $error;

    public float $fileDuration;

    public string $mccMnc;

    public string $messageId;

    public A22294a21e0a6f95f3711ca1f29de62bd2ce6d8bf890b9e41dadab263638faafPrice $price;

    public string $scenarioId;

    public string $scenarioName;

    public string $sentAt;

    public string $startTime;

    public A22294a21e0a6f95f3711ca1f29de62bd2ce6d8bf890b9e41dadab263638faafStatus $status;

    public string $to;

    public string $transcribedAudioFileUrl;
}
