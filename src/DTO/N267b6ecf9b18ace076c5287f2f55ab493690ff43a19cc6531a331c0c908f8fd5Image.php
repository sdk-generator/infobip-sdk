<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Alignment,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5AspectMode,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ComponentType,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Gravity,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Position
};
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Image extends DTO
{
    #[Discriminator('type', ['MESSAGE' => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5MessageAction::class, 'POSTBACK' => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5PostbackAction::class, 'URI' => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5UriAction::class])]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5MessageAction|N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5PostbackAction|N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5UriAction $action;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Alignment $align;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5AspectMode $aspectMode;

    public string $aspectRatio;

    public string $backgroundColor;

    #[Format('int32'), Range(min: 0, max: 20)]
    public int $flex;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Gravity $gravity;

    public string $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Position $position;

    public string $size;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ComponentType $type;

    #[Required, Length(min: 1)]
    public string $url;
}
