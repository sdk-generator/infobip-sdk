<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    F6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3ViberTemplateResponseNoDatesBody,
    F6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3ViberTemplateResponseNoDatesParams
};
use \InfobipSDK\Enums\{
    N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488TemplateCategory,
    N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488TemplateStatus
};
use \SDKRuntime\Models\DTO;

final class F6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3ViberTemplateResponseNoDates extends DTO
{
    public F6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3ViberTemplateResponseNoDatesBody $body;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488TemplateCategory $category;

    public string $name;

    public F6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3ViberTemplateResponseNoDatesParams $params;

    public string $sender;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488TemplateStatus $status;

    public string $templateId;

    public string $version;
}
