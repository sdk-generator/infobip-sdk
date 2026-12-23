<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GenericInstagramDmTemplateElementButtons;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class GenericInstagramDmTemplateElement extends DTO
{
    #[Items(min: 0, max: 3)]
    public GenericInstagramDmTemplateElementButtons $buttons;

    public InstagramDmDefaultAction $defaultAction;

    public string $imageUrl;

    #[Length(min: 0, max: 80)]
    public string $subtitle;

    #[Required, Length(min: 0, max: 80)]
    public string $title;
}
