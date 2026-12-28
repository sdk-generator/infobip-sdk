<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberTemplateResponseNoDatesArray;
use \InfobipSDK\DTOs\Viber\Resource1\Senders\BySender\Templates\Get\Paging;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetViberTemplatesResponse extends DTO
{
    public Paging $paging;

    #[Required]
    public ViberTemplateResponseNoDatesArray $templates;
}
