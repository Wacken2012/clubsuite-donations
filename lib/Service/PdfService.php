<?php
namespace OCA\ClubSuiteDonations\Service;

class PdfService {
    // Generate a PDF for a donation receipt. Tries Dompdf if available.
    // Returns a file identifier or path (string). In this scaffold we return
    // a placeholder path when no PDF library is present.
    public function generateReceiptPdf(array $data): string {
        $html = '<html><body>';
        $html .= '<h1>Spendenquittung</h1>';
        $html .= '<p>Spender: ' . htmlspecialchars($data['user_id'] ?? 'N/A') . '</p>';
        $html .= '<p>Betrag: ' . htmlspecialchars((string)($data['amount'] ?? '0.00')) . ' EUR</p>';
        $html .= '<p>Datum: ' . htmlspecialchars($data['date'] ?? '') . '</p>';
        $html .= '<p>Zweck: ' . htmlspecialchars($data['purpose'] ?? '') . '</p>';
        $html .= '</body></html>';

        if (class_exists('\Dompdf\Dompdf')) {
            try {
                $dompdf = new \Dompdf\Dompdf();
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $output = $dompdf->output();
                $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'spenden_receipt_' . time() . '.pdf';
                file_put_contents($path, $output);
                return $path;
            } catch (\Throwable $e) {
                // fallback to placeholder
            }
        }

        // Fallback: write HTML to temp file and return path to indicate generated artifact
        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'spenden_receipt_' . time() . '.html';
        file_put_contents($path, $html);
        return $path;
    }
}
