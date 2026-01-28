<?php
namespace OCA\ClubSuiteDonations\Db;

use OCP\IDBConnection;

class ReceiptMapper {
    private IDBConnection $db;
    public function __construct(IDBConnection $db) { $this->db = $db; }

    public function findById(int $id): ?ReceiptEntity {
        $qb = $this->db->getQueryBuilder();
        $qb->select('*')->from('clubsuite_receipts')->where($qb->expr()->eq('id', $qb->createNamedParameter($id)));
        $result = $qb->executeQuery();
        $row = $result->fetch();
        $result->closeCursor();
        if (!$row) return null;
        $e = new ReceiptEntity((int)$row['id']);
        $e->setDonationId((int)$row['donation_id']);
        $e->setReceiptNumber($row['receipt_number']);
        $e->setIssuedAt(new \DateTime($row['issued_at']));
        $e->setPdfFileId($row['pdf_file_id']);
        return $e;
    }

    public function create(ReceiptEntity $e): ReceiptEntity {
        $qb = $this->db->getQueryBuilder();
        $qb->insert('clubsuite_receipts')
            ->values([
                'donation_id' => $qb->createNamedParameter($e->getDonationId()),
                'receipt_number' => $qb->createNamedParameter($e->getReceiptNumber()),
                'issued_at' => $qb->createNamedParameter($e->getIssuedAt()->format('Y-m-d H:i:s')),
                'pdf_file_id' => $qb->createNamedParameter($e->getPdfFileId()),
            ]);
        $qb->executeStatement();
        return $e;
    }
}
