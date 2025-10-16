<?php

namespace App\Exports;

use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;

class DocumentsExport implements FromCollection
{
    protected $month;
    protected $year;
    protected $userId;

    public function __construct($month = null, $year = null, $userId = null)
    {
        $this->month = $month;
        $this->year = $year;
        $this->userId = $userId;
    }

    public function collection()
    {
        $query = Document::query();

        // ✅ กรองเดือน
        if ($this->month) {
            $query->whereMonth('created_at', $this->month);
        }

        // ✅ กรองปี
        if ($this->year) {
            $query->whereYear('created_at', $this->year);
        }

        // ✅ กรองเอกสารที่อัปโหลดโดย Employee คนที่ล็อกอิน
        if ($this->userId) {
            $query->where('uploaded_by', $this->userId);
        }

        // ✅ เลือกเฉพาะฟิลด์ที่สำคัญ
        return $query->select('title', 'original_filename', 'file_type', 'file_size', 'created_at')->get();
    }
}
