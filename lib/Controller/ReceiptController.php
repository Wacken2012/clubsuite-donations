<?php
namespace OCA\ClubSuiteDonations\Controller;

use OCP\AppFramework\OCSController;
use OCP\AppFramework\Http\JSONResponse;
use OCP\IRequest;
use OCA\ClubSuiteDonations\Service\ReceiptService;

class ReceiptController extends OCSController {
    private ReceiptService $service;
    public function __construct(string $appName, IRequest $request, ReceiptService $service) { parent::__construct($appName, $request); $this->service = $service; }

    public function index(): JSONResponse { return new JSONResponse([]); }

    public function create(): JSONResponse {
        $p = $this->request->getParams();
        $r = $this->service->createReceipt((int)($p['donation_id'] ?? 0), $p['receipt_number'] ?? '', new \DateTime($p['issued_at'] ?? 'now'), $p['pdf_file_id'] ?? null);
        return new JSONResponse(['id'=>$r->getId()], 201);
    }

    public function show(int $id): JSONResponse { $r = $this->service->getReceipt($id); if ($r === null) return new JSONResponse(['message'=>'Not found'], 404); return new JSONResponse(['id'=>$r->getId(),'receipt_number'=>$r->getReceiptNumber()]); }
}
