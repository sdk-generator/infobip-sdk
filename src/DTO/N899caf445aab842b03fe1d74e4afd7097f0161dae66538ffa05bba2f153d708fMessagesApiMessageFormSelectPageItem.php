<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageFormSelectPageItem extends DTO
{
    #[Required, Length(min: 1)]
    public string $identifier;

    public string $imageUrl;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Required, Length(min: 1)]
    public string $title;

    #[Required, Length(min: 1)]
    public string $value;
}
