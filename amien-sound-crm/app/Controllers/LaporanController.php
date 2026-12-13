<?php

namespace App\Controllers;

use App\Models\KuponModel;
use App\Models\RfmAnalyticsModel;
use App\Models\TargetPenjualanModel;

class LaporanController extends BaseController
{
    public function index(): string
    {
        return view('owner/laporan', $this->buildData());
    }

    public function cetak(): string
    {
        return view('laporan/cetak_laporan', $this->buildData());
    }

    private function buildData(): array
    {
        $startDate = (string) ($this->request->getGet('start_date') ?: date('Y-m-01', strtotime('-5 months')));
        $endDate   = (string) ($this->request->getGet('end_date') ?: date('Y-m-d'));
        $channel   = (string) ($this->request->getGet('channel') ?: 'all');

        $analytics = new RfmAnalyticsModel();
        $dash      = $analytics->getOwnerDashboardData();
        $report    = $analytics->getLaporanPenjualan($startDate, $endDate, $channel);
        $targetMap = (new TargetPenjualanModel())->getTargetMap();
        $ymEnd     = date('Y-m', strtotime($endDate));

        return [
            'title'       => 'Laporan Penjualan & Evaluasi CRM',
            'pageTitle'   => 'Laporan Penjualan, Promo & Retensi CRM',
            'startDate'   => $startDate,
            'endDate'     => $endDate,
            'channel'     => $channel,
            'report'      => $report,
            'kpis'        => $dash['kpis'],
            'segments'    => $dash['segment_counts'],
            'promos'      => (new KuponModel())->getStatistikPemakaian(),
            'monthTarget' => $targetMap[$ymEnd] ?? 0,
            'profil'      => toko_profil(),
        ];
    }
}
