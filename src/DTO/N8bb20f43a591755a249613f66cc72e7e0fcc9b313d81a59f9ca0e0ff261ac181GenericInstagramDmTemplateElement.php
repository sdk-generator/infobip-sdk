<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181GenericInstagramDmTemplateElementButtons;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181GenericInstagramDmTemplateElement extends DTO
{
    #[Items(min: 0, max: 3)]
    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181GenericInstagramDmTemplateElementButtons $buttons;

    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmDefaultAction $defaultAction;

    public string $imageUrl;

    #[Length(min: 0, max: 80)]
    public string $subtitle;

    #[Required, Length(min: 0, max: 80)]
    public string $title;
}
