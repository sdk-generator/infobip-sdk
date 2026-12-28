<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Line\Resource1\Messages\Post;

use \InfobipSDK\DTOs\Style;
use \InfobipSDK\Enums\{BubbleDirection, BubbleSize, LineNotificationContainerType};
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class BubbleContainer extends DTO
{
    public LineNotificationContainerType $type;

    #[Discriminator('type', ['MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public MessageAction|PostbackAction|UriAction $action;

    public Box $body;

    public BubbleDirection $direction;

    public Box $footer;

    public Box $header;

    public Image $hero;

    public BubbleSize $size;

    public Style $style;
}
