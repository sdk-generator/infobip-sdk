<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FormDataPages;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class FormData extends DTO
{
    #[Required, Items(min: 1)]
    public FormDataPages $pages;

    public bool $private;

    public bool $showSummary;

    public FormSplash $splash;

    #[Required, Length(min: 0, max: 20)]
    public string $startPageIdentifier;
}
