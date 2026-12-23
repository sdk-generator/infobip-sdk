<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{FlowButtonApiDataFlowAction, FlowButtonApiDataType};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class FlowButtonApiData extends DTO
{
    public FlowButtonApiDataType $type;

    public FlowButtonApiDataFlowAction $flowAction;

    public int $flowId;

    public string $navigateScreen;

    #[Length(min: 0, max: 25)]
    public string $text;
}
