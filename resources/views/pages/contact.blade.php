@extends('layouts.app')

@section('title', 'Liên hệ - Tour Travel')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Liên Hệ Với Chúng Tôi</h2>
                <p>Chúng tôi luôn sẵn sàng hỗ trợ bạn 24/7. Hãy liên hệ để được tư vấn tốt nhất!</p>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card shadow">
                        <div class="card-body p-4">
                            <h3 class="card-title mb-4">📝 Gửi Tin Nhắn</h3>
                            <form>
                                <div class="mb-3">
                                    <label for="name" class="form-label">👤 Họ tên</label>
                                    <input type="text" class="form-control" id="name" placeholder="Nhập họ tên của bạn"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">📧 Email</label>
                                    <input type="email" class="form-control" id="email" placeholder="Nhập địa chỉ email"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">📞 Số điện thoại</label>
                                    <input type="tel" class="form-control" id="phone" placeholder="Nhập số điện thoại">
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">💬 Tin nhắn</label>
                                    <textarea class="form-control" id="message" rows="5"
                                        placeholder="Mô tả yêu cầu của bạn..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-success btn-lg w-100">🚀 Gửi Tin Nhắn</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card shadow mb-4">
                        <div class="card-body p-4">
                            <h3 class="card-title mb-4">📍 Thông Tin Liên Hệ</h3>
                            <div class="mb-3">
                                <strong>🏢 Địa chỉ:</strong><br>
                                <span class="text-muted">123 Đường ABC, Quận XYZ, TP.HCM, Việt Nam</span>
                            </div>
                            <div class="mb-3">
                                <strong>📞 Điện thoại:</strong><br>
                                <span class="text-muted">0123 456 789 | 0987 654 321</span>
                            </div>
                            <div class="mb-3">
                                <strong>📧 Email:</strong><br>
                                <span class="text-muted">info@tourtravel.com | support@tourtravel.com</span>
                            </div>
                            <div class="mb-3">
                                <strong>🕒 Giờ làm việc:</strong><br>
                                <span class="text-muted">8:00 - 18:00 (Thứ 2 - Chủ nhật)</span>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow">
                        <div class="card-body p-4">
                            <h4 class="card-title mb-3">🌐 Theo Dõi Chúng Tôi</h4>
                            <div class="social-links">
                                <a href="#" class="me-3"><i class="fab fa-facebook-f"></i> Facebook</a>
                                <a href="#" class="me-3"><i class="fab fa-instagram"></i> Instagram</a>
                                <a href="#" class="me-3"><i class="fab fa-twitter"></i> Twitter</a>
                                <a href="#"><i class="fab fa-youtube"></i> YouTube</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection