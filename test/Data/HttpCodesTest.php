<?php

declare(strict_types=1);

namespace Test\Data;

use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use SimpleAsFuck\HttpCodes\Data\HttpCode;

final class HttpCodesTest extends TestCase
{
    #[TestWith([true, HttpCode::Ok])]
    #[TestWith([true, HttpCode::Created])]
    #[TestWith([true, HttpCode::Accepted])]
    #[TestWith([true, HttpCode::NonauthoritativeInformation])]
    #[TestWith([true, HttpCode::NoContend])]
    #[TestWith([true, HttpCode::ResetContent])]
    #[TestWith([true, HttpCode::PartialContent])]

    #[TestWith([false, HttpCode::Continue])]
    #[TestWith([false, HttpCode::SwitchingProtocols])]

    #[TestWith([false, HttpCode::MultipleChoices])]
    #[TestWith([false, HttpCode::MovedPermanently])]
    #[TestWith([false, HttpCode::Found])]
    #[TestWith([false, HttpCode::SeeOther])]
    #[TestWith([false, HttpCode::NotModified])]
    #[TestWith([false, HttpCode::UseProxy])]
    #[TestWith([false, HttpCode::Unused])]
    #[TestWith([false, HttpCode::TemporaryRedirect])]

    #[TestWith([false, HttpCode::BadRequest])]
    #[TestWith([false, HttpCode::Unauthorized])]
    #[TestWith([false, HttpCode::PaymentRequired])]
    #[TestWith([false, HttpCode::Forbidden])]
    #[TestWith([false, HttpCode::NotFound])]
    #[TestWith([false, HttpCode::MethodNotAllowed])]
    #[TestWith([false, HttpCode::NotAcceptable])]
    #[TestWith([false, HttpCode::ProxyAuthenticationRequired])]
    #[TestWith([false, HttpCode::RequestTimeout])]
    #[TestWith([false, HttpCode::Conflict])]
    #[TestWith([false, HttpCode::Gone])]
    #[TestWith([false, HttpCode::LengthRequired])]
    #[TestWith([false, HttpCode::PreconditionFailed])]
    #[TestWith([false, HttpCode::RequestEntityTooLarge])]
    #[TestWith([false, HttpCode::RequestUriTooLong])]
    #[TestWith([false, HttpCode::UnsupportedMediaType])]
    #[TestWith([false, HttpCode::RequestedRangeNotSatisfiable])]
    #[TestWith([false, HttpCode::ExpectationFailed])]
    #[TestWith([false, HttpCode::IAmATeapot])]
    #[TestWith([false, HttpCode::MisdirectedRequest])]
    #[TestWith([false, HttpCode::UnprocessableEntity])]
    #[TestWith([false, HttpCode::TooManyRequests])]

    #[TestWith([false, HttpCode::InternalServerError])]
    #[TestWith([false, HttpCode::NotImplemented])]
    #[TestWith([false, HttpCode::BadGateway])]
    #[TestWith([false, HttpCode::ServiceUnavailable])]
    #[TestWith([false, HttpCode::GatewayTimeout])]
    #[TestWith([false, HttpCode::VersionNotSupported])]

    public function testSuccess(bool $expected, HttpCode $httpCode): void
    {
        self::assertSame($expected, $httpCode->success());
    }
}
