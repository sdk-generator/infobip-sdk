<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsOutboundFileContentSuggestions;
use \InfobipSDK\Enums\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsOutboundMessageContentType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsOutboundFileContent extends DTO
{
    #[Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62ResourceSchema $file;

    #[Items(min: 0, max: 11)]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsOutboundFileContentSuggestions $suggestions;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62Resource $thumbnail;

    #[Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsOutboundMessageContentType $type;
}
