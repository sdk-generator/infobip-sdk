<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Viber\Resource1\Message\Video\Post;

use \SDKRuntime\Attributes\{Format, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class VideoContent extends DTO
{
    #[Length(min: 1, max: 30)]
    public string $buttonTitle;

    #[Required, Format('int32'), Range(min: 1, max: 600)]
    public int $mediaDuration;

    #[Required, Pattern(''), Length(min: 0, max: 1000)]
    public string $mediaUrl;

    #[Length(min: 1, max: 1000)]
    public string $text;

    #[Required, Pattern(''), Length(min: 1)]
    public string $thumbnailUrl;
}
