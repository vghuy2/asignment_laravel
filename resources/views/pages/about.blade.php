@extends('layouts.app')

@section('title', 'Giới thiệu - Tour Travel')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Giới Thiệu Về Tour Travel</h2>
                <p>Khám phá hành trình của chúng tôi trong việc mang đến những trải nghiệm du lịch tuyệt vời</p>
            </div>

            <div class="row mb-5">
                <div class="col-lg-6">
                    <h3 class="mb-4">🎯 Sứ Mệnh Của Chúng Tôi</h3>
                    <p class="lead">Mang đến cho khách hàng những trải nghiệm du lịch tuyệt vời, tạo nên những kỷ niệm đáng
                        nhớ và góp phần phát triển ngành du lịch Việt Nam thông qua dịch vụ chuyên nghiệp và tận tâm.</p>
                </div>
                <div class="col-lg-6">
                    <h3 class="mb-4">🔭 Tầm Nhìn</h3>
                    <p class="lead">Trở thành công ty du lịch uy tín nhất Việt Nam, được khách hàng tin tưởng và lựa chọn
                        làm đối tác du lịch hàng đầu, mang đến những giá trị vượt trội cho cộng đồng.</p>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-12">
                    <h3 class="text-center mb-4">💎 Giá Trị Cốt Lõi</h3>
                    <div class="row">
                        <div class="col-md-3 mb-4">
                            <div class="card text-center h-100 shadow">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <span style="font-size: 3rem;">⭐</span>
                                    </div>
                                    <h5 class="card-title">Chất Lượng Dịch Vụ</h5>
                                    <p class="card-text">Cam kết mang đến dịch vụ tốt nhất với tiêu chuẩn cao cấp.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card text-center h-100 shadow">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <span style="font-size: 3rem;">🎩</span>
                                    </div>
                                    <h5 class="card-title">Tính Chuyên Nghiệp</h5>
                                    <p class="card-text">Đội ngũ giàu kinh nghiệm, am hiểu sâu sắc về du lịch.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card text-center h-100 shadow">
                                <div class="card-body">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <span style="font-size: 3rem;">🛡️</span>
                                        </div>
                                        <h5 class="card-title">Sự An Toàn</h5>
                                        <p class="card-text">Đặt sự an toàn của khách hàng lên hàng đầu trong mọi chuyến đi.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="card text-center h-100 shadow">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <span style="font-size: 3rem;">🤝</span>
                                        </div>
                                        <h5 class="card-title">Tôn Trọng Khách Hàng</h5>
                                        <p class="card-text">Luôn lắng nghe và đáp ứng nhu cầu của quý khách.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 text-center">
                        <div class="card shadow">
                            <div class="card-body p-5">
                                <h3 class="mb-4">🚀 Sẵn Sàng Khởi Hành?</h3>
                                <p class="lead mb-4">Hãy liên hệ với chúng tôi để bắt đầu hành trình khám phá thế giới!</p>
                                <a href="{{ route('contact') }}" class="btn btn-success btn-lg me-3">📞 Liên Hệ Ngay</a>
                                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">🏠 Xem Tour</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
@endsection