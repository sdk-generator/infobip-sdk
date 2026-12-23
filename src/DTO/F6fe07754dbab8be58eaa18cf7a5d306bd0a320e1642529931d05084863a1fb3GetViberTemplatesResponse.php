<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3GetViberTemplatesResponseTemplates;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class F6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3GetViberTemplatesResponse extends DTO
{
    public F6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3Paging $paging;

    #[Required]
    public F6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3GetViberTemplatesResponseTemplates $templates;
}
