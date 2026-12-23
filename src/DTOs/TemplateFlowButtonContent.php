<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplateFlowButtonContentData;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateFlowButtonContent extends DTO
{
    #[Required]
    public string $type;

    public TemplateFlowButtonContentData $data;

    #[Length(min: 0, max: 3000)]
    public string $flowToken;
}
