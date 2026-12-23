<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edWorkflowStatus;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edCreateUpdateArticleRequest extends DTO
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
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edWorkflowStatus $status;

    #[Required]
    public Strings $tags;
}
