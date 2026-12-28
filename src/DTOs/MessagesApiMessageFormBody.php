<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageFormBody\Pages;
use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageFormBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    public string $imageUrl;

    public bool $isPrivate;

    #[Required, Length(min: 1)]
    public Pages $pages;

    public bool $showSummary;

    #[Required, Length(min: 0, max: 20)]
    public string $startPageIdentifier;

    #[Required, Length(min: 1)]
    public string $text;
}
