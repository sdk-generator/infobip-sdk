<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageFormSelectPageItem extends DTO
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
