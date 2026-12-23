<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ComponentType,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5TextDecoration,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5TextStyle,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Weight
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Span extends DTO
{
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ComponentType $type;

    public string $color;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5TextDecoration $decoration;

    public string $size;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5TextStyle $style;

    #[Length(min: 1)]
    public string $text;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Weight $weight;
}
