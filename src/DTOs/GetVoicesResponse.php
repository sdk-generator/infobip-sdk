<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SynthesisVoiceResponseArray;
use \SDKRuntime\Models\DTO;

final class GetVoicesResponse extends DTO
{
    public SynthesisVoiceResponseArray $voices;
}
