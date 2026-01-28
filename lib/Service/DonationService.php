<?php
namespace OCA\ClubSuiteDonations\Service;

use OCA\ClubSuiteDonations\Db\DonationMapper;
use OCA\ClubSuiteDonations\Db\DonationEntity;

class DonationService {
    private DonationMapper $mapper;
    public function __construct(DonationMapper $mapper) { $this->mapper = $mapper; }

    public function createDonation(string $userId, float $amount, \DateTime $date, ?string $purpose = null): DonationEntity {
        $e = new DonationEntity();
        $e->setUserId($userId);
        $e->setAmount($amount);
        $e->setDate($date);
        $e->setPurpose($purpose);
        $e->setCreatedAt(new \DateTime());
        return $this->mapper->create($e);
    }

    public function getDonation(int $id): ?DonationEntity { return $this->mapper->findById($id); }

    public function listDonations(int $limit = 50, int $offset = 0, string $sort = 'date', string $order = 'DESC', ?string $userId = null): array {
        $res = $this->mapper->findAllPaginated($limit, $offset, $sort, $order, $userId);
        // return lightweight DTOs
        $dto = array_map(function($e) {
            return [
                'id' => $e->getId(),
                'user_id' => $e->getUserId(),
                'amount' => $e->getAmount(),
                'date' => $e->getDate()->format('Y-m-d'),
                'purpose' => $e->getPurpose(),
            ];
        }, $res['rows']);
        return ['total' => $res['total'], 'rows' => $dto];
    }
}
