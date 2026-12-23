<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageFormBodyPages;
use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageFormBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    public string $imageUrl;

    public bool $isPrivate;

    #[Items(min: 1)]
    public MessagesApiMessageFormBodyPages $pages;

    public bool $showSummary;

    #[Length(min: 0, max: 20)]
    public string $startPageIdentifier;

    #[Length(min: 1)]
    public string $text;
}
