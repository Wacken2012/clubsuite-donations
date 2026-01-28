<?php
namespace OCA\ClubSuiteDonations\Service;

class ExportService {
    // Simple CSV export helper
    public function exportDonationsCsv(array $donations): string {
        $lines = ["id,user_id,amount,date,purpose,receipt_id,created_at"]; 
        foreach ($donations as $d) {
            $lines[] = implode(',', [
                $d->getId(), $d->getUserId(), $d->getAmount(), $d->getDate()->format('Y-m-d'), '"'.($d->getPurpose() ?? '').'"', $d->getReceiptId(), $d->getCreatedAt()->format('Y-m-d H:i:s')
            ]);
        }
        return implode("\n", $lines);
    }
}
