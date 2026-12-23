<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConnectWithNewCallRequest extends DTO
{
    #[Required]
    public ActionCallRequest $callRequest;

    public ActionConferenceRequest $conferenceRequest;

    public bool $connectOnEarlyMedia;

    public RingbackGeneration3 $ringbackGeneration;
}
