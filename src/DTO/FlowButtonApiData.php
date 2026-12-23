<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{MessagesApiMessageFlowActionType, Type18};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class FlowButtonApiData extends DTO
{
    public Type18 $type;

    public MessagesApiMessageFlowActionType $flowAction;

    public int $flowId;

    public string $navigateScreen;

    #[Length(min: 0, max: 25)]
    public string $text;
}
