<?php

namespace App\Filament\Resources\ContactSubmissions\Schemas;

use App\Models\ContactSubmission;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactSubmissionForm
{
    /**
     * Ô chỉ xem: TextEntry hiển thị đủ nội dung, tự xuống dòng (ô input disabled bị cắt chữ).
     *
     * @param  array<string, string>|null  $labels  Bảng ánh xạ mã -> nhãn hiển thị
     */
    private static function entry(string $field, string $label, ?array $labels = null): TextEntry
    {
        $entry = TextEntry::make($field)
            ->label($label)
            ->placeholder('—')
            ->extraAttributes(['class' => 'whitespace-pre-line break-words'])
            ->copyable(in_array($field, ['phone', 'email'], true));
        if ($labels !== null) {
            $entry->formatStateUsing(fn ($state) => $labels[$state] ?? $state);
        }

        return $entry;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin liên hệ')
                    ->columns(2)
                    ->schema([
                        self::entry('name', 'Họ tên'),
                        self::entry('phone', 'Số điện thoại'),
                        self::entry('email', 'Email'),
                        self::entry('company', 'Công ty'),
                        self::entry('job_title', 'Chức danh', ContactSubmission::JOB_TITLES),
                        self::entry('company_size', 'Quy mô nhân sự', ContactSubmission::COMPANY_SIZES),
                        self::entry('service_interest', 'Giải pháp quan tâm'),
                        self::entry('source', 'Nguồn biểu mẫu', [
                            'lead-form' => 'Form nhanh (lead-form)',
                            'contact-form' => 'Trang Liên hệ (contact-form)',
                        ]),
                        self::entry('message', 'Nội dung cần tư vấn')->columnSpanFull(),
                    ]),
                Section::make('Xử lý')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->label('Trạng thái')
                            ->options(ContactSubmission::STATUSES)
                            ->default('new')
                            ->required(),
                        Select::make('assigned_to')
                            ->label('Người phụ trách')
                            ->relationship('assignee', 'name')
                            ->searchable()
                            ->preload(),
                    ]),
            ]);
    }
}
