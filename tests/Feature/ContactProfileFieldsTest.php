<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactProfileFieldsTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $extra = []): array
    {
        return array_merge([
            'name' => 'Nguyễn Văn A',
            'phone' => '0912345678',
            'message' => 'Cần tư vấn TaskFlow',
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

    public function test_fields_are_optional(): void
    {
        $this->postJson('/lien-he', $this->payload())->assertOk();
        $this->assertNull(ContactSubmission::firstOrFail()->job_title);
    }

    public function test_rejects_unknown_values(): void
    {
        $this->postJson('/lien-he', $this->payload(['job_title' => 'hacker', 'company_size' => '9']))
            ->assertStatus(422)->assertJsonPath('errors.job_title.0', 'Giá trị chức danh không hợp lệ.');
    }

    public function test_forms_render_both_selects(): void
    {
        $this->seed();
        $html = $this->get('/lien-he')->assertOk()->getContent();
        $this->assertStringContainsString('name="job_title"', $html);
        $this->assertStringContainsString('name="company_size"', $html);
        $this->assertStringContainsString('Trên 1.000 nhân sự', $html);
    }
}
