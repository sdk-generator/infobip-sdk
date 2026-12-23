<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40ActionConferenceRequest extends DTO
{
    #[Format('int32')]
    public int $maxDuration;

    public string $name;

    public N4811a3a9108d5f90b8934012403f954f20270c436bdecbc318a80214cf54fc02ConferenceRecordingRequest $recording;
}
