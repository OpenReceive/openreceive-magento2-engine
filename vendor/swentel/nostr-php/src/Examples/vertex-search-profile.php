<?php

// License: MIT (swentel/nostr-php, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

use OpenReceive\Magento\Vendor\swentel\nostr\Event\Event;
use OpenReceive\Magento\Vendor\swentel\nostr\Filter\Filter;
use OpenReceive\Magento\Vendor\swentel\nostr\Key\Key;
use OpenReceive\Magento\Vendor\swentel\nostr\Message\EventMessage;
use OpenReceive\Magento\Vendor\swentel\nostr\Message\RequestMessage;
use OpenReceive\Magento\Vendor\swentel\nostr\Relay\Relay;
use OpenReceive\Magento\Vendor\swentel\nostr\RelayResponse\RelayResponseOk;
use OpenReceive\Magento\Vendor\swentel\nostr\Request\Request;
use OpenReceive\Magento\Vendor\swentel\nostr\Sign\Sign;

require __DIR__ . '/../../vendor/autoload.php';

/**
 * This snippet show how to integrate the
 * Search Profiles endpoint of Vertex.
 * Docs: https://vertexlab.io/docs/endpoints/search-profiles/
 */

try {
    $event = new Event();
    $event->setKind(5315);
    $search = 'jack';
    $sort = 'globalPagerank';
    $limit = "10";
    $event->setTags([
        ['param', 'search', $search],
        ['param', 'sort', $sort],
        ['param', 'limit', $limit],
    ]);
    /**
     * You should use a private key here with credits from Vertex.
     */
    $private_key = new Key();
    $private_key = $private_key->generatePrivateKey();
    $signer = new Sign();
    $signer->signEvent($event, $private_key);
    // Send search request event to relay wss://relay.vertexlab.io
    $relay = new Relay('wss://relay.vertexlab.io');
    $eventMessage = new EventMessage($event);
    $relay->setMessage($eventMessage);
    $request = new Request($relay, $eventMessage);
    $response = $request->send();
    foreach ($response as $relayUrl => $relayResponses) {
        foreach ($relayResponses as $relayResponse) {
            if ($relayResponse->isSuccess && $relayResponse instanceof RelayResponseOk) {
                $event_id = $relayResponse->eventId;
                echo $event_id . PHP_EOL;
                $relay = new Relay($relayUrl);
                $filter = new Filter();
                $filter->setKinds([6315, 7000]);
                $filter->setTags([
                    '#e' => [$event_id],
                ]);
                $filters = [$filter];
                $requestMessage = new RequestMessage($event_id, $filters);
                $request = new Request($relay, $requestMessage);
                $responses = $request->send();
                if (empty($responses)) {
                    throw new \RuntimeException(sprintf('Response from relay %s is empty', $relay->getUrl()));
                }
                print_r($responses) . PHP_EOL;
            }
        }
    }
} catch (Exception $e) {
    print 'Exception error: ' . $e->getMessage() . PHP_EOL;
}
