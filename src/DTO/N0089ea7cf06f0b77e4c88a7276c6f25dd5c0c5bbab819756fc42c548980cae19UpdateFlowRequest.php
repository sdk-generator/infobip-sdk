<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19UpdateFlowRequestCategories;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19UpdateFlowRequest extends DTO
{
    public N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19UpdateFlowRequestCategories $categories;

    #[Length(min: 1, max: 200)]
    public string $name;
}
