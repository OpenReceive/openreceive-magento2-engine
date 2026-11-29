<?php

// License: MIT (swentel/nostr-php, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

namespace OpenReceive\Magento\Vendor\swentel\nostr\Relay;

use OpenReceive\Magento\Vendor\swentel\nostr\MessageInterface;
use OpenReceive\Magento\Vendor\swentel\nostr\RelayInterface;
use OpenReceive\Magento\Vendor\swentel\nostr\RelayResponse\RelayResponse;
use OpenReceive\Magento\Vendor\WebSocket;

class Relay implements RelayInterface
{
    /**
     * The relay URL.
     *
     * @var string
     */
    private string $url;

    /**
     * The message to be sent.
     *
     * @var MessageInterface
     */
    protected MessageInterface $message;

    /**
     * The payload to be sent.
     *
     * @var string
     */
    private string $payload;

    /**
     * The WebSocket client.
     *
     * @var OpenReceive\Magento\Vendor\WebSocket\Client|null
     */
    private ?\OpenReceive\Magento\Vendor\WebSocket\Client $client = null;

    /**
     * Relay constructor.
     *
     * @param string $url
     *   The socket URL.
     */
    public function __construct(string $url, ?MessageInterface $message = null)
    {
        $this->url = $url;
        $this->validateUrl();
        // Backwards compatibility for version <1.2.4
        if ($message !== null) {
            $this->setMessage($message);
        }
        $this->client = new \OpenReceive\Magento\Vendor\WebSocket\Client($this->url);
    }

    private function validateUrl(): void
    {
        if (!preg_match('/^(ws|wss):\/\//', $this->url)) {
            throw new \InvalidArgumentException('Invalid URL format. URL must start with ws:// or wss://');
        }
    }

    /**
     * {@inheritdoc}
     */
    public function setUrl(string $url): void
    {
        $this->validateUrl();
        $this->url = $url;
    }

    /**
     * {@inheritdoc}
     */
    public function getUrl(): string
    {
        return $this->url;
    }

    /**
     * {@inheritdoc}
     */
    public function setMessage(MessageInterface $message): void
    {
        $this->setPayload($message->generate());
        $this->message = $message;
    }

    /**
     * @param string $payload
     */
    private function setPayload(string $payload): void
    {
        $this->payload = $payload;
    }

    /**
     * {@inheritdoc}
     */
    public function send(): RelayResponse
    {
        // TODO: deprecate this and replace with $request->send($relay, $message) logic.

        try {
            if ($this->client === null) {
                $this->client = new \OpenReceive\Magento\Vendor\WebSocket\Client($this->url);
            }
            $this->client->text($this->payload);
            $response = $this->client->receive();
            $this->client->disconnect();
            if ($response === null) {
                throw new \RuntimeException('Websocket client response is null');
            }
            $result = RelayResponse::create(json_decode($response->getContent()));
        } catch (\OpenReceive\Magento\Vendor\WebSocket\Exception\ClientException $e) {
            $result = [
                'ERROR',
                '',
                false,
                $e->getMessage(),
            ];
        }
        return $result;
    }

    /**
     * {@inheritdoc}
     */
    public function connect(): void
    {
        $this->validateUrl();
        $this->client = new \OpenReceive\Magento\Vendor\WebSocket\Client($this->url);
        $this->client->connect();
    }

    /**
     * {@inheritdoc}
     */
    public function isConnected(): bool
    {
        if ($this->client === null) {
            return false;
        }
        return $this->client->isConnected();
    }

    /**
     * {@inheritdoc}
     */
    public function disconnect(): void
    {
        if ($this->isConnected()) {
            $this->client->disconnect();
        }
    }

    /**
     * Get the WebSocket client.
     *
     * @return OpenReceive\Magento\Vendor\WebSocket\Client
     */
    public function getClient(): \OpenReceive\Magento\Vendor\WebSocket\Client
    {
        return $this->client;
    }
}
