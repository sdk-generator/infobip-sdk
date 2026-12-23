<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TtsPlaceholderSayAsApiModel,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TtsPlaceholderTypeApiModel
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866GetPlaceholdersApiResponse extends DTO
{
    #[Format('int32')]
    public int $placeholderPaddingSize;

    public string $placeholderValue;

    public bool $requiresSSML;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TtsPlaceholderSayAsApiModel $sayAs;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TtsPlaceholderTypeApiModel $type;
}
