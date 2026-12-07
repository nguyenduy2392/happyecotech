<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactSubmissions\Pages\EditContactSubmission;
use App\Models\ContactSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminContactViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_view_shows_full_text_without_disabled_inputs(): void
    {
        $this->seed();
        $admin = User::query()->first();
        $this->actingAs($admin);

        $long = str_repeat('Cần tư vấn triển khai TaskFlow cho toàn bộ đơn vị. ', 12);
        $row = ContactSubmission::create([
            'name' => 'Nguyễn Văn A', 'phone' => '0912345678', 'company' => 'Công ty TNHH Một Cái Tên Rất Dài Happy',
            'job_title' => 'ceo', 'company_size' => '61-200', 'service_interest' => 'taskflow',
            'source' => 'lead-form', 'message' => $long, 'status' => 'new',
        ]);

        $html = Livewire::test(EditContactSubmission::class, ['record' => $row->getRouteKey()])
            ->assertSee('CEO / Founder / Chủ tịch')
            ->assertSee('61 – 200 nhân sự')
            ->assertSee('Công ty TNHH Một Cái Tên Rất Dài Happy')
            ->assertSee(trim($long))
            ->html();

        // Thông tin liên hệ hiển thị dạng văn bản, không còn input/textarea/select disabled bị cắt chữ.
        $this->assertDoesNotMatchRegularExpression('/<(input|textarea|select)\b[^>]*\bdisabled\b/', $html);
        $this->assertStringNotContainsString('<textarea', $html);
    }
}
