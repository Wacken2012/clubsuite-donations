<?php
namespace OCA\ClubSuiteDonations\Service;

use OCA\ClubSuiteDonations\Db\ReceiptMapper;
use OCA\ClubSuiteDonations\Db\ReceiptEntity;

class ReceiptService {
    private ReceiptMapper $mapper;
    public function __construct(ReceiptMapper $mapper) { $this->mapper = $mapper; }

    public function createReceipt(int $donationId, string $receiptNumber, \DateTime $issuedAt, ?string $pdfFileId = null): ReceiptEntity {
        $e = new ReceiptEntity();
        $e->setDonationId($donationId);
        $e->setReceiptNumber($receiptNumber);
        $e->setIssuedAt($issuedAt);
        $e->setPdfFileId($pdfFileId);
        return $this->mapper->create($e);
    }

    public function getReceipt(int $id): ?ReceiptEntity { return $this->mapper->findById($id); }
}
