<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Request\UriParams;

final class IdentifierSenderPath extends UriParams
{
    #[Required, Pattern('^([0-9]{1,15}|[A-Z]{2}\\..*)$')]
    public string $identifier;

    #[Required, Pattern('[0-9]+'), Length(min: 1, max: 15)]
    public string $sender;
}
