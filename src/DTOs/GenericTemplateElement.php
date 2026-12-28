<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GenericTemplateElement\Buttons;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class GenericTemplateElement extends DTO
{
    #[Length(min: 0, max: 3)]
    public Buttons $buttons;

    public DefaultAction $defaultAction;

    public string $imageUrl;

    #[Length(min: 0, max: 80)]
    public string $subtitle;

    #[Required, Length(min: 0, max: 80)]
    public string $title;
}
