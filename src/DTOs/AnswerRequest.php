<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\CallRecordingRequest;
use \SDKRuntime\Models\DTO;

final class AnswerRequest extends DTO
{
    public StringMap $customData;

    public CallRecordingRequest $recording;
}
