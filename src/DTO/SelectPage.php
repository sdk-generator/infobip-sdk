<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\SelectPageItems;
use \InfobipSDK\Enums\MessagesApiMoEventFormSelectionType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class SelectPage extends DTO
{
    #[Required]
    public MessagesApiMoEventFormSelectionType $type;

    #[Items(min: 1)]
    public SelectPageItems $items;

    public bool $multipleSelection;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    public bool $submitForm;

    #[Length(min: 0, max: 200)]
    public string $subtitle;

    #[Length(min: 0, max: 200)]
    public string $title;
}
