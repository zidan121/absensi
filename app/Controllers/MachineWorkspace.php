<?php

namespace App\\Controllers;

use CodeIgniter\\HTTP\\ResponseInterface;

class MachineWorkspace extends BaseController
{
    private function config(string $slug): ?array
    {
        $map = [
            'smpit' => ['title' => 'Mesin SMPIT', 'units' => ['SMPIT'], 'scope' => 'SMPIT'],
            'rait-kbit' => ['title' => 'Mesin RAIT & KBIT', 'units' => ['RAIT', 'KBIT'], 'scope' => 'RAIT & KBIT'],
        ];
        return $map[$slug] ?? null;
    }

    public function index(string $slug)
    {
        $config = $this->config($slug);
        if (!$config) return redirect()->to('/')->with('error', 'Ruang kerja mesin tidak ditemukan.');

        $db = db_connect();
        $devices = $db->table('devices')
            ->groupStart()
                ->whereIn('unit_scope', $config['units'])
                ->orWhere('unit_scope', $config['scope'])
                ->orLike('unit_scope', 'RAIT')
                ->orLike('unit_scope', 'KBIT')
            ->groupEnd()
            ->orderBy('device_name', 'ASC')->get()->getResultArray();
        $deviceIds = array_map('intval', array_column($devices, 'id'));
        $totalScans = 0;
        $latestScan = null;
        if ($deviceIds) {
            $totalScans = (int) $db->table('attendance_logs')->whereIn('device_id', $deviceIds)->countAllResults();
            $latest = $db->table('attendance_logs')->selectMax('scanned_at')->whereIn('device_id', $deviceIds)->get()->getRowArray();
            $latestScan = $latest['scanned_at'] ?? null;
        }

        return view('machines/workspace', [
            'title' => $config['title'],
            'config' => $config,
            'slug' => $slug,
            'devices' => $devices,
            'totalScans' => $totalScans,
            'latestScan' => $latestScan,
        ]);
    }

    public function scans(string $slug)
    {
        $config = $this->config($slug);
        if (!$config) return redirect()->to('/')->with('error', 'Ruang kerja mesin tidak ditemukan.');

        $db = db_connect();
        $devices = $db->table('devices')
            ->groupStart()
                ->whereIn('unit_scope', $config['units'])
                ->orWhere('unit_scope', $config['scope'])
                ->orLike('unit_scope', $config['scope'])
            ->groupEnd()->get()->getResultArray();
        $ids = array_map('intval', array_column($devices, 'id'));
        $rows = [];
        $total = 0;
        if ($ids) {
            $total = (int) $db->table('attendance_logs')->whereIn('device_id', $ids)->countAllResults();
            $builder = $db->table('attendance_logs al')
                ->select('al.*, d.device_name, e.full_name, e.employee_code, e.position')
                ->join('devices d', 'd.id = al.device_id', 'left')
                ->join('employees e', 'e.fingerprint_device_id = al.device_id AND e.fingerprint_pin = al.pin', 'left')
                ->whereIn('al.device_id', $ids);
            $start = trim((string) $this->request->getGet('start_date'));
            $end = trim((string) $this->request->getGet('end_date'));
            $pin = trim((string) $this->request->getGet('pin'));
            if ($start !== '' && preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $start)) $builder->where('al.scanned_at >=', $start . ' 00:00:00');
            if ($end !== '' && preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $end)) $builder->where('al.scanned_at <=', $end . ' 23:59:59');
            if ($pin !== '') $builder->where('al.pin', $pin);
            $rows = $builder->orderBy('al.scanned_at', 'DESC')->limit(2000)->get()->getResultArray();
        }

        return view('machines/scans', [
            'title' => 'Data Scan ' . $config['title'],
            'config' => $config,
            'slug' => $slug,
            'devices' => $devices,
            'rows' => $rows,
            'total' => $total,
            'startDate' => $this->request->getGet('start_date') ?? '',
            'endDate' => $this->request->getGet('end_date') ?? '',
            'pin' => $this->request->getGet('pin') ?? '',
        ]);
    }
}
