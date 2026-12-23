<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454LogKakaoAlimOutboundContent extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Discriminator('type', ['TEMPLATE' => N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimOutboundTemplateContent::class])]
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimOutboundTemplateContent $content;

    public string $destination;

    public string $doneAt;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454MessageError $error;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454Platform $platform;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454MessageStatus $status;
}
