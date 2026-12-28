<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GenericInstagramDmTemplateElement\Buttons;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class GenericInstagramDmTemplateElement extends DTO
{
    #[Length(min: 0, max: 3)]
    public Buttons $buttons;

    public InstagramDmDefaultAction $defaultAction;

    public string $imageUrl;

    #[Length(min: 0, max: 80)]
    public string $subtitle;

    #[Required, Length(min: 0, max: 80)]
    public string $title;
}
