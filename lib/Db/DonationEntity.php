<?php
namespace OCA\ClubSuiteDonations\Db;

class DonationEntity {
    private ?int $id;
    private string $userId;
    private float $amount;
    private \DateTime $date;
    private ?string $purpose;
    private ?int $receiptId;
    private \DateTime $createdAt;

    public function __construct(?int $id = null) {
        $this->id = $id;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }
    public function getUserId(): string { return $this->userId; }
    public function setUserId(string $u): void { $this->userId = $u; }
    public function getAmount(): float { return $this->amount; }
    public function setAmount(float $a): void { $this->amount = $a; }
    public function getDate(): \DateTime { return $this->date; }
    public function setDate(\DateTime $d): void { $this->date = $d; }
    public function getPurpose(): ?string { return $this->purpose; }
    public function setPurpose(?string $p): void { $this->purpose = $p; }
    public function getReceiptId(): ?int { return $this->receiptId; }
    public function setReceiptId(?int $r): void { $this->receiptId = $r; }
    public function getCreatedAt(): \DateTime { return $this->createdAt; }
    public function setCreatedAt(\DateTime $t): void { $this->createdAt = $t; }
}
