<?php

// License: MIT (swentel/nostr-php, bundled by OpenReceive; see its LICENSE file).

declare(strict_types=1);

use OpenReceive\Magento\Vendor\swentel\nostr\Filter\Filter;
use OpenReceive\Magento\Vendor\swentel\nostr\Message\RequestMessage;
use OpenReceive\Magento\Vendor\swentel\nostr\Relay\Relay;
use OpenReceive\Magento\Vendor\swentel\nostr\Relay\RelaySet;
use OpenReceive\Magento\Vendor\swentel\nostr\Request\Request;
use OpenReceive\Magento\Vendor\swentel\nostr\Subscription\Subscription;

require __DIR__ . '/../../vendor/autoload.php';

try {
    $subscription = new Subscription();

    $filter1 = new Filter();
    $filter1->setAuthors(
        [
            'npub1qe3e5wrvnsgpggtkytxteaqfprz0rgxr8c3l34kk3a9t7e2l3acslezefe', // Just Sebastix his npub.
        ],
    );
    $filter1->setKinds([1]);
    $filter1->setLimit(100);
    $filters = [$filter1];
    $requestMessage = new RequestMessage($subscription->getId(), $filters);
    $relays = [
        new Relay('wss://relay.ditto.pub'),
        new Relay('wss://nos.lol'),
        new Relay('wss://nostr.wine'),
    ];
    $relaySet = new RelaySet();
    $relaySet->setRelays($relays);
    $request = new Request($relaySet, $requestMessage);
    $response = $request->send();

    foreach ($response as $relayUrl => $relayResponses) {
        print 'Received ' . count($response[$relayUrl]) . ' message(s) received from relay ' . $relayUrl . PHP_EOL;
        foreach ($relayResponses as $message) {
            if ($message->type === 'EVENT') {
                print $message->event->content . PHP_EOL;
            }
        }
    }
} catch (Exception $e) {
    print $e->getMessage() . PHP_EOL;
}
