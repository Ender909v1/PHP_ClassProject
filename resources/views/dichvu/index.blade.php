@extends('layouts.app')

@section('title', 'Dịch vụ ô tô cũ')

@section('content')
<div class="py-4">
    <div class="text-center mb-4">
        <h1 class="fw-bold">Dịch vụ chuyên nghiệp cho xe cũ</h1>
        <p class="text-muted fs-5">Chúng tôi hỗ trợ kiểm định, sửa chữa, định giá và đăng tin bán xe theo yêu cầu.</p>
    </div>

    <div class="row g-4">
        @foreach($services as $service)
            <div class="col-md-6 col-lg-3">
                <div class="service-card p-4 h-100 shadow-sm">
                    <div class="mb-3 text-danger fs-2"><i class="{{ $service['icon'] }}"></i></div>
                    <h5 class="fw-bold">{{ $service['title'] }}</h5>
                    <p class="text-secondary">{{ $service['description'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mt-5 border-0 shadow-sm p-4" style="border-radius: 16px;">
        <div class="row align-items-center gy-3">
            <div class="col-md-8">
                <h4 class="fw-bold">Cần gói dịch vụ theo yêu cầu?</h4>
                <p class="mb-0 text-muted">Chỉ cần để lại thông tin xe hoặc yêu cầu, đội ngũ chúng tôi sẽ liên hệ hỗ trợ giải pháp trọn gói.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('xe.create') }}" class="btn btn-danger btn-lg px-4 fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i> Đăng tin bán xe</a>
            </div>
        </div>
    </div>
</div>
@endsection
