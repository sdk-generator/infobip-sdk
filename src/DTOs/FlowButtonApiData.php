<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{CatalogButtonApiDataType, FlowButtonApiDataFlowAction};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FlowButtonApiData extends DTO
{
    public CatalogButtonApiDataType $type;

    #[Required]
    public FlowButtonApiDataFlowAction $flowAction;

    #[Required]
    public int $flowId;

    public string $navigateScreen;

    #[Required, Length(min: 0, max: 25)]
    public string $text;
}
