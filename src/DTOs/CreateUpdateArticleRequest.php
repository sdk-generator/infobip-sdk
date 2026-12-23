<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\WorkflowStatus;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateUpdateArticleRequest extends DTO
{
    #[Required]
    public string $categoryId;

    #[Required, Length(min: 1)]
    public string $content;

    public string $folderId;

    #[Required]
    public Strings $links;

    #[Required, Length(min: 3, max: 255)]
    public string $name;

    #[Required]
    public WorkflowStatus $status;

    #[Required]
    public Strings $tags;
}
