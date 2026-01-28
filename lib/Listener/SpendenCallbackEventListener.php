<?php
namespace OCA\ClubSuiteDonations\Listener;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;

use OCA\ClubSuiteDonations\Events\SpendenCallbackEvent;

class SpendenCallbackEventListener implements IEventListener {
    public function handle(Event $event): void {
        if (!($event instanceof SpendenCallbackEvent)) {
            return;
        }
        $payload = $event->getPayload();
        $event->triggerCallback(['handledBy' => 'Spenden', 'count' => count($payload)]);
    }
}
