<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateFieldConditionApiRequestConditionalFields;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateFieldConditionApiRequest extends DTO
{
    #[Required, Items(min: 1, max: 2147483647)]
    public N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateFieldConditionApiRequestConditionalFields $conditionalFields;

    public string $id;

    #[Required]
    public string $value;
}
