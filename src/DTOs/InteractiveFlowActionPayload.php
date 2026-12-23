<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveFlowActionPayloadData;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveFlowActionPayload extends DTO
{
    public InteractiveFlowActionPayloadData $data;

    #[Required, Length(min: 1)]
    public string $screen;
}
