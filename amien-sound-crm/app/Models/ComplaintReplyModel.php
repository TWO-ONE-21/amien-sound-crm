<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplaintReplyModel extends Model
{
    protected $table          = 'complaint_replies';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'complaint_id',
        'sender_type',
        'sender_id',
        'sender_name',
        'pesan',
        'created_at',
    ];

    public function getForTicket(int $complaintId): array
    {
        return $this->db->table($this->table)
            ->where('complaint_id', $complaintId)
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
