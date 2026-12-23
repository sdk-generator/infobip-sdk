<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19CreateFlowRequestCategories;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19CreateFlowRequest extends DTO
{
    #[Required, Items(min: 1)]
    public N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19CreateFlowRequestCategories $categories;

    public string $cloneFlowId;

    #[Required, Length(min: 1, max: 200)]
    public string $name;
}
