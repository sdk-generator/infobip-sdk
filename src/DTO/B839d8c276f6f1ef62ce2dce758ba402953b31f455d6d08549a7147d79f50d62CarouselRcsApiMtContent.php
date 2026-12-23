<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CarouselRcsApiMtContentContents,
    B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CarouselRcsApiMtContentSuggestions
};
use \InfobipSDK\Enums\{
    B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62FreeFormRcsApiMtContentType,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Height
};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CarouselRcsApiMtContent extends DTO
{
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62FreeFormRcsApiMtContentType $type;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Height $cardWidth;

    #[Items(min: 2, max: 10)]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CarouselRcsApiMtContentContents $contents;

    #[Items(min: 0, max: 10)]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CarouselRcsApiMtContentSuggestions $suggestions;
}
