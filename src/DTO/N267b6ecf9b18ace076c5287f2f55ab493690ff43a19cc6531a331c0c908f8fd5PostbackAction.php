<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ActionType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5PostbackAction extends DTO
{
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ActionType $type;

    #[Length(min: 0, max: 1000)]
    public string $data;

    #[Length(min: 0, max: 300)]
    public string $displayText;

    #[Length(min: 0, max: 20)]
    public string $label;
}
