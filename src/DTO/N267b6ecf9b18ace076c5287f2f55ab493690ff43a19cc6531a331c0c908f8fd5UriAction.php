<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ActionType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5UriAction extends DTO
{
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ActionType $type;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5AltUri $altUri;

    #[Length(min: 0, max: 20)]
    public string $label;

    #[Length(min: 0, max: 1000)]
    public string $uri;
}
