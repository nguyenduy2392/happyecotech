<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ContactProfileFieldsTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $extra = []): array
    {
        return array_merge([
            'name' => 'Nguyễn Văn A',
            'phone' => '0912345678',
            'company' => 'Công ty Demo',
            'job_title' => 'manager',
            'company_size' => '16-30',
            'solution' => 'taskflow',
            'consent' => '1',
        ], $extra);
    }

    public function test_stores_job_title_and_company_size(): void
    {
        $this->postJson('/lien-he', $this->payload(['job_title' => 'ceo', 'company_size' => '201-500']))
            ->assertOk()->assertJson(['ok' => true]);

        $row = ContactSubmission::firstOrFail();
        $this->assertSame('ceo', $row->job_title);
        $this->assertSame('201-500', $row->company_size);
    }

    public function test_only_email_and_message_are_optional(): void
    {
        $this->postJson('/lien-he', $this->payload())->assertOk();
        $this->assertNull(ContactSubmission::firstOrFail()->email);

        foreach (['name', 'phone', 'company', 'job_title', 'company_size', 'solution', 'consent'] as $field) {
            Cache::flush(); // tránh chạm giới hạn tần suất giữa các lần thử
            $this->postJson('/lien-he', array_replace($this->payload(), [$field => '']))
                ->assertStatus(422)->assertJsonValidationErrors($field === 'solution' ? 'service_id' : $field);
        }
    }

    public function test_rejects_unknown_values(): void
    {
        $this->postJson('/lien-he', $this->payload(['job_title' => 'hacker', 'company_size' => '9']))
            ->assertStatus(422)->assertJsonPath('errors.job_title.0', 'Giá trị chức danh không hợp lệ.');
    }

    public function test_forms_render_required_marks_and_both_selects(): void
    {
        $this->seed();
        $html = $this->get('/lien-he')->assertOk()->getContent();
        $this->assertStringContainsString('name="job_title"', $html);
        $this->assertStringContainsString('name="company_size"', $html);
        $this->assertStringContainsString('Trên 1.000 nhân sự', $html);
        // Họ tên, SĐT, công ty, chức danh, quy mô, giải pháp, đồng ý = 7 dấu *
        $this->assertSame(7, substr_count($html, '<span class="text-danger-600" aria-hidden="true">*</span>'));
        $this->assertDoesNotMatchRegularExpression('/id="c-message"[^>]*required/', $html);
    }
}
