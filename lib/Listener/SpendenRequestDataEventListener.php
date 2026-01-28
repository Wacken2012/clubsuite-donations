<?php
namespace OCA\ClubSuiteDonations\Listener;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;

use OCA\ClubSuiteDonations\Events\SpendenRequestDataEvent;

class SpendenRequestDataEventListener implements IEventListener {
    public function handle(Event $event): void {
        if (!($event instanceof SpendenRequestDataEvent)) {
            return;
        }
        $data = ['app' => 'Spenden', 'donations' => 0];
        $event->respond($data);
    }
}
