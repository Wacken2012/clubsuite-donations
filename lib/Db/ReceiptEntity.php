<?php
namespace OCA\ClubSuiteDonations\Db;

class ReceiptEntity {
    private ?int $id;
    private int $donationId;
    private string $receiptNumber;
    private \DateTime $issuedAt;
    private ?string $pdfFileId;

    public function __construct(?int $id = null) { $this->id = $id; }
    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }
    public function getDonationId(): int { return $this->donationId; }
    public function setDonationId(int $d): void { $this->donationId = $d; }
    public function getReceiptNumber(): string { return $this->receiptNumber; }
    public function setReceiptNumber(string $n): void { $this->receiptNumber = $n; }
    public function getIssuedAt(): \DateTime { return $this->issuedAt; }
    public function setIssuedAt(\DateTime $t): void { $this->issuedAt = $t; }
    public function getPdfFileId(): ?string { return $this->pdfFileId; }
    public function setPdfFileId(?string $id): void { $this->pdfFileId = $id; }
}
