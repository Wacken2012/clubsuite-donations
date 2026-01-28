<?php
namespace OCA\ClubSuiteDonations\Listener;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;

use OCA\ClubSuiteDonations\Events\SpendenBasicEvent;

class SpendenBasicEventListener implements IEventListener {
    public function handle(Event $event): void {
        if (!($event instanceof SpendenBasicEvent)) {
            return;
        }
        error_log('SpendenBasicEvent received in Spenden: ' . $event->getId());
    }
}
