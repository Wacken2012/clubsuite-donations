<?php
namespace OCA\ClubSuiteDonations\Controller;

use OCP\AppFramework\OCSController;
use OCP\AppFramework\Http\JSONResponse;
use OCP\IRequest;
use OCA\ClubSuiteDonations\Service\DonationService;

class DonationController extends OCSController {
    private DonationService $service;
    public function __construct(string $appName, IRequest $request, DonationService $service) { parent::__construct($appName, $request); $this->service = $service; }

    public function index(): JSONResponse {
        $limit = (int)($this->request->getParam('limit') ?? 50);
        $offset = (int)($this->request->getParam('offset') ?? 0);
        $sort = $this->request->getParam('sort') ?? 'date';
        $order = $this->request->getParam('order') ?? 'DESC';
        $userId = $this->request->getParam('user_id');
        return new JSONResponse($this->service->listDonations($limit, $offset, $sort, $order, $userId));
    }

    public function create(): JSONResponse {
        $p = $this->request->getParams();
        $d = $this->service->createDonation($p['user_id'] ?? '', (float)($p['amount'] ?? 0), new \DateTime($p['date'] ?? 'now'), $p['purpose'] ?? null);
        return new JSONResponse(['id'=>$d->getId()], 201);
    }

    public function show(int $id): JSONResponse { $d = $this->service->getDonation($id); if ($d === null) return new JSONResponse(['message'=>'Not found'], 404); return new JSONResponse(['id'=>$d->getId(),'user_id'=>$d->getUserId(),'amount'=>$d->getAmount()]); }
}
