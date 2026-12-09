<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /** @var CLIRequest|IncomingRequest */
    protected $request;

    protected $helpers = ['form', 'url', 'tiketin'];

    /** Logged-in user from the session: id, name, email, role. Null for guests. */
    protected ?array $user = null;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->user = session('user');
    }

    protected function isAdmin(): bool
    {
        return ($this->user['role'] ?? null) === 'admin';
    }

    /** Event the current admin/organizer may manage, or 404 (ownership check, PRD 3). */
    protected function ownedEvent(int $id): array
    {
        $event = model('EventModel')->find($id);
        if (! $event || (! $this->isAdmin() && (int) $event['organizer_id'] !== (int) $this->user['id'])) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $event;
    }

    /** Ids of events the current user manages (all for admin). */
    protected function ownedEventIds(): array
    {
        $m = model('EventModel')->select('id');
        if (! $this->isAdmin()) {
            $m->where('organizer_id', $this->user['id']);
        }

        return array_map('intval', array_column($m->findAll(), 'id')) ?: [0];
    }
}
