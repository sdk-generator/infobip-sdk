<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{InteractiveFlowAction, InteractiveFlowActionMode};
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveFlowActionContent extends DTO
{
    #[Required, Length(min: 1, max: 20)]
    public string $callToActionButton;

    public InteractiveFlowAction $flowAction;

    public InteractiveFlowActionPayload $flowActionPayload;

    #[Required, Length(min: 1)]
    public string $flowId;

    #[Format('int32')]
    public int $flowMessageVersion;

    #[Required, Length(min: 1)]
    public string $flowToken;

    public InteractiveFlowActionMode $mode;
}
