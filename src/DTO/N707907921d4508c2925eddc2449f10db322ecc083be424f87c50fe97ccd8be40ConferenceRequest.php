<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40ConferenceRequest extends DTO
{
    #[Required]
    public string $callsConfigurationId;

    #[Format('int32')]
    public int $maxDuration;

    public string $name;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Platform $platform;

    public N4811a3a9108d5f90b8934012403f954f20270c436bdecbc318a80214cf54fc02ConferenceRecordingRequest $recording;
}
