<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SelectPageItemArray;
use \InfobipSDK\Enums\FormPageType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SelectPage extends DTO
{
    #[Required]
    public FormPageType $type;

    #[Required, Length(min: 1)]
    public SelectPageItemArray $items;

    public bool $multipleSelection;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Required, Length(min: 0, max: 20)]
    public string $pageIdentifier;

    public bool $submitForm;

    #[Required, Length(min: 0, max: 200)]
    public string $subtitle;

    #[Length(min: 0, max: 200)]
    public string $title;
}
