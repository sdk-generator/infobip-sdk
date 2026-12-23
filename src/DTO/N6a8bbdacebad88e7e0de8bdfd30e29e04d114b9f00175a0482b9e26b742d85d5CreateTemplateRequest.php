<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5CreateTemplateRequestParams;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5CreateTemplateRequest extends DTO
{
    #[Length(min: 0, max: 400)]
    public string $note;

    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5CreateTemplateRequestParams $params;

    #[Discriminator('type', ['AUTHENTICATION' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5AuthenticationTemplate::class, 'CUSTOM' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5CustomTemplate::class, 'PAYMENT_REQUEST' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5PaymentRequestTemplate::class, 'SERVICE_REVIEW' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ServiceReviewTemplate::class, 'VOUCHER' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5VoucherTemplate::class]), Required]
    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5AuthenticationTemplate|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5CustomTemplate|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5PaymentRequestTemplate|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ServiceReviewTemplate|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5VoucherTemplate $templateContent;

    #[Required, Length(min: 10, max: 60)]
    public string $templateName;

    #[Required, Length(min: 1, max: 200)]
    public string $trackingId;
}
