<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactSubmission extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = [
        'new' => 'Mới',
        'in_progress' => 'Đang xử lý',
        'resolved' => 'Đã xử lý',
        'spam' => 'Spam',
        'archived' => 'Lưu trữ',
    ];

    public const JOB_TITLES = [
        'ceo' => 'CEO / Founder / Chủ tịch',
        'director' => 'Giám đốc (CFO, CTO, GĐ nhân sự, VP)',
        'manager' => 'Quản lý (Manager)',
        'staff' => 'Nhân viên (Staff)',
        'other' => 'Vị trí khác (Other)',
    ];

    public const COMPANY_SIZES = [
        '1-15' => '1 – 15 nhân sự',
        '16-30' => '16 – 30 nhân sự',
        '31-60' => '31 – 60 nhân sự',
        '61-200' => '61 – 200 nhân sự',
        '201-500' => '201 – 500 nhân sự',
        '501-1000' => '501 – 1.000 nhân sự',
        '1000+' => 'Trên 1.000 nhân sự',
    ];

    protected $fillable = [
        'name', 'phone', 'email', 'company', 'job_title', 'company_size', 'service_id', 'service_interest',
        'message', 'source', 'idempotency_key', 'status', 'assigned_to', 'ip_address', 'user_agent', 'consent',
    ];

    protected $casts = [
        'consent' => 'boolean',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ContactNote::class)->latest();
    }
}
