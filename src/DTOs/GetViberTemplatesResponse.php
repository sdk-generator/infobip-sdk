<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GetViberTemplatesResponseTemplates;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetViberTemplatesResponse extends DTO
{
    public Paging3 $paging;

    #[Required]
    public GetViberTemplatesResponseTemplates $templates;
}
