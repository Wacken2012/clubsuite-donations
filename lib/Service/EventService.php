<?php
namespace OCA\ClubSuiteDonations\Service;

use OCP\EventDispatcher\IEventDispatcher;
use OCA\ClubSuiteDonations\Events\SpendenBasicEvent;
use OCA\ClubSuiteDonations\Events\SpendenCallbackEvent;
use OCA\ClubSuiteDonations\Events\SpendenRequestDataEvent;

class EventService {
    private IEventDispatcher $dispatcher;

    public function __construct(IEventDispatcher $dispatcher) {
        $this->dispatcher = $dispatcher;
    }

    public function dispatchBasicEvent(array $payload): void {
        $event = new SpendenBasicEvent(uniqid('sp_', true), time(), $payload);
        $this->dispatcher->dispatch($event);
    }

    public function dispatchCallbackEvent(array $payload, callable $callback): void {
        $event = new SpendenCallbackEvent(uniqid('sp_cb_', true), time(), $payload, $callback);
        $this->dispatcher->dispatch($event);
    }

    public function dispatchRequestDataEvent(callable $callback): void {
        $event = new SpendenRequestDataEvent(uniqid('sp_req_', true), time(), [], $callback);
        $this->dispatcher->dispatch($event);
    }
}
