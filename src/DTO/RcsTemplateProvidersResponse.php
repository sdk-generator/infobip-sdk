<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"providers":{"uniqueItems":true}}}')]
final class RcsTemplateProvidersResponse extends DTO
{
    #[Required]
    public Strings $providers;
}
