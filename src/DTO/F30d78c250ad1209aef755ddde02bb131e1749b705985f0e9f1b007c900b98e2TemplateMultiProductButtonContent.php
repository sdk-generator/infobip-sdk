<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateMultiProductButtonContentSections;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateMultiProductButtonContent extends DTO
{
    #[Required]
    public string $type;

    #[Items(min: 1, max: 10)]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateMultiProductButtonContentSections $sections;

    #[Length(min: 0, max: 3000)]
    public string $thumbnailProductRetailerId;
}
