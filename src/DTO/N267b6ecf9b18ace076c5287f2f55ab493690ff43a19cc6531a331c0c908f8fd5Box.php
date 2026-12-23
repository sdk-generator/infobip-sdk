<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5BoxContents;
use \InfobipSDK\Enums\{
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5BoxLayout,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ComponentType,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Position
};
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Box extends DTO
{
    #[Discriminator('type', ['MESSAGE' => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5MessageAction::class, 'POSTBACK' => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5PostbackAction::class, 'URI' => N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5UriAction::class])]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5MessageAction|N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5PostbackAction|N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5UriAction $action;

    public string $backgroundColor;

    public string $borderColor;

    public string $borderWidth;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5BoxContents $contents;

    public string $cornerRadius;

    #[Format('int32'), Range(min: 0, max: 20)]
    public int $flex;

    public string $height;

    #[Required]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5BoxLayout $layout;

    public string $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public string $paddingAll;

    public string $paddingBottom;

    public string $paddingEnd;

    public string $paddingStart;

    public string $paddingTop;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Position $position;

    public string $spacing;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ComponentType $type;

    public string $width;
}
