<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FormData\Pages;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FormData extends DTO
{
    #[Required, Length(min: 1)]
    public Pages $pages;

    public bool $private;

    public bool $showSummary;

    public FormSplash $splash;

    #[Required, Length(min: 0, max: 20)]
    public string $startPageIdentifier;
}
