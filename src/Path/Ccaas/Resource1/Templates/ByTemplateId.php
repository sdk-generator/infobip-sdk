<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Ccaas\Resource1\Templates;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByTemplateId extends UriParams
{
    #[Length(min: 1)]
    public string $templateId;
}
