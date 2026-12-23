<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DialogHangupSource,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DialogState
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N5fc49137a7b003ca1d8c4957601417b8ed884356b7fbc49afe416dd5c098a0bdDialogLogResponse extends DTO
{
    public string $callsConfigurationId;

    #[Length(max: 128)]
    public string $childCallId;

    #[Length(max: 128)]
    public string $dialogId;

    public int $duration;

    public string $endTime;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ErrorCodeInfo $errorCode;

    public string $establishTime;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DialogHangupSource $hangupSource;

    #[Length(max: 128)]
    public string $parentCallId;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Platform $platform;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DialogRecordingLog $recording;

    public string $startTime;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DialogState $state;
}
