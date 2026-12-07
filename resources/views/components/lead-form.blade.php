@props([
    'id' => 'lead-form',
    'serviceId' => null,
    'tone' => 'light',
])
{{-- Form lead ngắn: Họ tên, SĐT, Công ty, Chức danh, Quy mô, Giải pháp (tất cả bắt buộc, đánh dấu *). POST về contact.submit với source=lead-form (không cần message). --}}
@php
    $services = \App\Models\Service::query()->published()->ordered()->get(['id', 'name', 'slug']);
    $selected = old('service_id', $serviceId);
    // Trang công khai được cache HTML: token CSRF không được nằm trong HTML cache -> lấy qua endpoint (luồng A) khi có.
    $tokenUrl = \Illuminate\Support\Facades\Route::has('csrf.token') ? route('csrf.token', [], false) : null;
@endphp
@if ($tokenUrl)
    <noscript><p class="rounded-2xl border border-ink-200 p-4">Biểu mẫu nhanh cần JavaScript. Vui lòng dùng <a class="font-semibold underline" href="{{ route('contact') }}#contact-form">trang Liên hệ</a> hoặc gọi hotline.</p></noscript>
@endif
<form method="POST" action="{{ route('contact.submit') }}" class="grid gap-4" novalidate data-lead-form data-ajax-form @if ($tokenUrl) data-csrf-deferred data-csrf-endpoint="{{ $tokenUrl }}" @endif>
    <div data-form-status tabindex="-1" class="hidden" aria-live="polite"></div>
    @if ($tokenUrl)
        <input type="hidden" name="_token" value="" data-csrf-from="{{ $tokenUrl }}" />
    @else
        @csrf
    @endif
    <input type="hidden" name="source" value="lead-form" />
    <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
        <label for="{{ $id }}-website">Không điền vào ô này</label>
        <input type="text" id="{{ $id }}-website" name="website" tabindex="-1" autocomplete="off" />
    </div>

    <div class="field">
        <label for="{{ $id }}-name">Họ và tên <span class="text-danger-600" aria-hidden="true">*</span></label>
        <input class="input" type="text" id="{{ $id }}-name" name="name" value="{{ old('name') }}" autocomplete="name" required
            @error('name') aria-invalid="true" aria-describedby="{{ $id }}-name-err" @enderror />
        @error('name') <p id="{{ $id }}-name-err" class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="{{ $id }}-phone">Số điện thoại <span class="text-danger-600" aria-hidden="true">*</span></label>
        <input class="input" type="tel" inputmode="tel" id="{{ $id }}-phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" required
            @error('phone') aria-invalid="true" aria-describedby="{{ $id }}-phone-err" @enderror />
        @error('phone') <p id="{{ $id }}-phone-err" class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="{{ $id }}-company">Công ty / Đơn vị <span class="text-danger-600" aria-hidden="true">*</span></label>
        <input class="input" type="text" id="{{ $id }}-company" name="company" value="{{ old('company') }}" autocomplete="organization" required
            @error('company') aria-invalid="true" aria-describedby="{{ $id }}-company-err" @enderror />
        @error('company') <p id="{{ $id }}-company-err" class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="{{ $id }}-job-title">Chức danh <span class="text-danger-600" aria-hidden="true">*</span></label>
        <select class="input" id="{{ $id }}-job-title" name="job_title" autocomplete="organization-title" required
            @error('job_title') aria-invalid="true" aria-describedby="{{ $id }}-job-title-err" @enderror>
            <option value="">Chọn chức danh</option>
            @foreach (\App\Models\ContactSubmission::JOB_TITLES as $key => $label)
                <option value="{{ $key }}" @selected(old('job_title') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('job_title') <p id="{{ $id }}-job-title-err" class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="{{ $id }}-company-size">Quy mô nhân sự <span class="text-danger-600" aria-hidden="true">*</span></label>
        <select class="input" id="{{ $id }}-company-size" name="company_size" required
            @error('company_size') aria-invalid="true" aria-describedby="{{ $id }}-company-size-err" @enderror>
            <option value="">Chọn quy mô</option>
            @foreach (\App\Models\ContactSubmission::COMPANY_SIZES as $key => $label)
                <option value="{{ $key }}" @selected(old('company_size') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('company_size') <p id="{{ $id }}-company-size-err" class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="{{ $id }}-service">Giải pháp quan tâm <span class="text-danger-600" aria-hidden="true">*</span></label>
        <select class="input" id="{{ $id }}-service" name="service_id" required
            @error('service_id') aria-invalid="true" aria-describedby="{{ $id }}-service-err" @enderror>
            <option value="">Chọn giải pháp quan tâm</option>
            @foreach ($services as $svc)
                <option value="{{ $svc->id }}" data-slug="{{ $svc->slug }}" @selected((string) $selected === (string) $svc->id)>{{ $svc->name }}</option>
            @endforeach
        </select>
        @error('service_id') <p id="{{ $id }}-service-err" class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label class="flex items-start gap-3 font-normal">
            <input type="checkbox" name="consent" value="1" class="mt-1 size-5 accent-brand-600" @checked(old('consent')) required
                @error('consent') aria-invalid="true" aria-describedby="{{ $id }}-consent-err" @enderror />
            <span>Tôi đồng ý để Happy Ecotech liên hệ tư vấn qua thông tin trên. <span class="text-danger-600" aria-hidden="true">*</span></span>
        </label>
        @error('consent') <p id="{{ $id }}-consent-err" class="field-error">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="btn btn-primary btn-lg w-full">Nhận tư vấn</button>
</form>
