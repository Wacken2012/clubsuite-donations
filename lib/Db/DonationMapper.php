<?php
namespace OCA\ClubSuiteDonations\Db;

use OCP\IDBConnection;
use OCP\IConfig;

class DonationMapper {
    private IDBConnection $db;
    public function __construct(IDBConnection $db) { $this->db = $db; }

    public function findById(int $id): ?DonationEntity {
        $qb = $this->db->getQueryBuilder();
        $qb->select('*')->from('clubsuite_donations')->where($qb->expr()->eq('id', $qb->createNamedParameter($id)));
        $result = $qb->executeQuery();
        $row = $result->fetch();
        $result->closeCursor();
        if (!$row) return null;
        $e = new DonationEntity((int)$row['id']);
        $e->setUserId($row['user_id']);
        $e->setAmount((float)$row['amount']);
        $e->setDate(new \DateTime($row['date']));
        $e->setPurpose($row['purpose']);
        $e->setReceiptId($row['receipt_id'] ? (int)$row['receipt_id'] : null);
        $e->setCreatedAt(new \DateTime($row['created_at']));
        return $e;
    }

    public function create(DonationEntity $e): DonationEntity {
        $qb = $this->db->getQueryBuilder();
        $qb->insert('clubsuite_donations')
            ->values([
                'user_id' => $qb->createNamedParameter($e->getUserId()),
                'amount' => $qb->createNamedParameter($e->getAmount()),
                'date' => $qb->createNamedParameter($e->getDate()->format('Y-m-d H:i:s')),
                'purpose' => $qb->createNamedParameter($e->getPurpose()),
                'receipt_id' => $qb->createNamedParameter($e->getReceiptId()),
                'created_at' => $qb->createNamedParameter($e->getCreatedAt()->format('Y-m-d H:i:s')),
            ]);
        $qb->executeStatement();
        return $e;
    }

    public function findAll(int $limit = 50, int $offset = 0): array {
        return $this->findAllPaginated($limit, $offset, 'date', 'DESC')['rows'];
    }

    public function findAllPaginated(int $limit = 50, int $offset = 0, string $sort = 'date', string $order = 'DESC', ?string $userId = null): array {
        $qb = $this->db->getQueryBuilder();
        $qb->select('*')->from('clubsuite_donations');
        
        if ($userId) {
            $qb->where($qb->expr()->eq('user_id', $qb->createNamedParameter($userId)));
        }
        
        $qb->orderBy($sort, $order)->setMaxResults($limit)->setFirstResult($offset);
        $result = $qb->executeQuery();
        $rows = [];
        while ($r = $result->fetch()) { $rows[] = $this->findById((int)$r['id']); }
        $result->closeCursor();
        
        // approximate total count
        $countQb = $this->db->getQueryBuilder();
        $countQb->select($countQb->func()->count('id'))->from('clubsuite_donations');
        if ($userId) {
            $countQb->where($countQb->expr()->eq('user_id', $countQb->createNamedParameter($userId)));
        }
        $countResult = $countQb->executeQuery();
        $total = (int)$countResult->fetchOne();
        $countResult->closeCursor();
        return ['total' => $total, 'rows' => $rows];
    }
}
