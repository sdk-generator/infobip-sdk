<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\IntegrationType2;
use \SDKRuntime\Attributes\{Discriminator, RequestOnly};
use \SDKRuntime\Models\DTO;

final class N477ea179b1fa759a5e4ddd5edaa6af94d896d40bcb5c4181a042ac252296aeceMoReport extends DTO
{
    #[RequestOnly]
    public IntegrationType2 $integrationType;

    #[Discriminator('type', ['FILE' => N477ea179b1fa759a5e4ddd5edaa6af94d896d40bcb5c4181a042ac252296aeceFileMessage::class, 'TEXT' => N477ea179b1fa759a5e4ddd5edaa6af94d896d40bcb5c4181a042ac252296aeceTextMessage::class]), RequestOnly]
    public N477ea179b1fa759a5e4ddd5edaa6af94d896d40bcb5c4181a042ac252296aeceFileMessage|N477ea179b1fa759a5e4ddd5edaa6af94d896d40bcb5c4181a042ac252296aeceTextMessage $message;

    #[RequestOnly]
    public string $callbackData;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public string $messageId;

    #[RequestOnly]
    public string $pairedMessageId;

    #[RequestOnly]
    public N3307df001c42dd833d79f33c79b6946b4d01c30ce33030254141df9a2298b3c8Price $price;

    #[RequestOnly]
    public string $receivedAt;

    #[RequestOnly]
    public string $to;
}
