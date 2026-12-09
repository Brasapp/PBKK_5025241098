<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\ReportService;
use App\Services\ServiceException;

class ReportController extends BaseController
{
    public function index()
    {
        [$type, $from, $to] = $this->filters();

        try {
            $report = (new ReportService())->build($type, $this->user, $from, $to);
        } catch (ServiceException $e) {
            return redirect()->to('/admin/reports')->with('error', $e->getMessage());
        }

        return view('admin/reports', ['report' => $report, 'types' => ReportService::TYPES, 'type' => $type, 'from' => $from, 'to' => $to]);
    }

    public function export()
    {
        [$type, $from, $to] = $this->filters();
        $svc    = new ReportService();
        if (! isset(ReportService::TYPES[$type])) {
            return redirect()->to('/admin/reports')->with('error', 'Jenis laporan tidak dikenal.');
        }
        $report = $svc->build($type, $this->user, $from, $to);
        $name  = "laporan-{$type}-" . date('Ymd-His');

        if ($this->request->getGet('format') === 'xlsx') {
            return $this->response->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
                ->setHeader('Content-Disposition', "attachment; filename=\"{$name}.xlsx\"")->setBody($svc->xlsx($report));
        }

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', "attachment; filename=\"{$name}.pdf\"")->setBody($svc->pdf($report + ['from' => $from, 'to' => $to]));
    }

    private function filters(): array
    {
        $date = static fn ($v) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $v) ? $v : null;

        return [
            (string) ($this->request->getGet('type') ?: 'sales'),
            $date($this->request->getGet('from')),
            $date($this->request->getGet('to')),
        ];
    }
}
