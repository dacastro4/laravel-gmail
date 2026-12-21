<?php

use Dacastro4\LaravelGmail\Traits\Replyable;
use PHPUnit\Framework\TestCase;

class ReplyThreadTest extends TestCase
{
    private function makeReply()
    {
        return new class {
            use Replyable;

            public $headers = [];

            public function threadHeaders()
            {
                $this->setReplyThread();

                return $this->symfonyEmail->getHeaders();
            }

            public function getHeaders()
            {
                return $this->headers;
            }

            public function getThreadId()
            {
                return 'thread';
            }

            public function getId()
            {
            }

            public function getSubject()
            {
            }

            public function getReplyTo()
            {
            }

            public function getUser()
            {
            }

            protected function setMessage(\Google_Service_Gmail_Message $message)
            {
            }
        };
    }

    public function testReplyWithoutReferences()
    {
        $reply = $this->makeReply();
        $reply->headers = [(object) ['key' => 'Message-ID', 'value' => '<parent@example.test>']];
        $headers = $reply->threadHeaders();
        self::assertSame('<parent@example.test>', $headers->get('In-Reply-To')->getBodyAsString());
        self::assertSame('<parent@example.test>', $headers->get('References')->getBodyAsString());
        self::assertFalse($headers->has('Message-ID'));
    }

    public function testReplyExtendsExistingReferences()
    {
        $reply = $this->makeReply();
        $reply->headers = [
            (object) ['key' => 'Message-Id', 'value' => '<parent@example.test>'],
            (object) ['key' => 'References', 'value' => '<root@example.test>'],
        ];
        $headers = $reply->threadHeaders();
        self::assertSame('<root@example.test> <parent@example.test>', $headers->get('References')->getBodyAsString());
    }

    public function testMissingHeaders()
    {
        $headers = $this->makeReply()->threadHeaders();
        self::assertFalse($headers->has('In-Reply-To'));
        self::assertFalse($headers->has('References'));
    }
}
