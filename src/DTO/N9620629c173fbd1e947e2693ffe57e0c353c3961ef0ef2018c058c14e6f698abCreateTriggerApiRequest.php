<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abCreateTriggerApiRequestExpression;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abCreateTriggerApiRequest extends DTO
{
    #[Required]
    public N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abCreateTriggerApiRequestExpression $expression;

    #[Required]
    public string $formId;

    public bool $isEnabled;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
