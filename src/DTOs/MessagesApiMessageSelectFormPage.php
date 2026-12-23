<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageSelectFormPageItems;
use \InfobipSDK\Enums\MessagesApiMessageFormPageType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageSelectFormPage extends DTO
{
    #[Required]
    public MessagesApiMessageFormPageType $type;

    #[Items(min: 1)]
    public MessagesApiMessageSelectFormPageItems $items;

    public bool $multipleSelection;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    public bool $submitForm;

    #[Length(min: 1)]
    public string $text;

    public string $title;
}
