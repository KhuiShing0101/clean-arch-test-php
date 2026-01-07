<?php

namespace Tests\Domain\User;

use PHPUnit\Framework\TestCase;
use App\Domain\User\Email;

class EmailTest extends TestCase
{
    public function testValidEmailAccepted(): void
    {
        $email = new Email('john@example.com');
        $this->assertEquals('john@example.com', $email->getValue());
    }

    public function testInvalidFormatRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Email('invalid');
    }

    public function testGetDomainExtractsDomain(): void
    {
        $email = new Email('user@example.com');
        $this->assertEquals('example.com', $email->getDomain());
    }

    public function testEqualsComparesByValue(): void
    {
        $email1 = new Email('test@example.com');
        $email2 = new Email('test@example.com');
        $email3 = new Email('other@example.com');

        $this->assertTrue($email1->equals($email2));
        $this->assertFalse($email1->equals($email3));
    }
}