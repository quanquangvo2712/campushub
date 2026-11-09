@extends('layouts.main')

@section('title', 'Trang chủ | UniClub')
@section('hideDefaultFooter', 'true')

@section('content')
    <div class="home-page">
        <div class="home-sync"><span></span> Đã có bản cập nhật mới <a href="#">Bấm để tải lại</a></div>

        <section class="home-hero">
            <div class="home-hero-copy">
                <span class="home-term">NHIỆM KỲ 2024 - 2025</span>
                <h1>Học tập &amp; Hoạt động cùng UniClub, <em>bứt phá</em> từng chặng đường.</h1>
                <p>Nền tảng vận hành tập trung: quản lý sự kiện khoa học, điểm danh thông minh qua QR, tích lũy và ghi nhận Điểm Rèn Luyện (ĐRL) tự động.</p>
                <div class="home-hero-stats">
                    <div><strong>12</strong><span>Sự kiện nhiệm kỳ</span></div>
                    <div><strong>450+</strong><span>Thành viên tích cực</span></div>
                    <div><strong>98%</strong><span>Tham gia &amp; QR</span></div>
                </div>
            </div>
            <div class="home-hero-art">
                <div class="home-art-tags"><span>✦ AI &amp; Tech</span><span>♡ Tình nguyện</span></div>
                <img src="{{ asset('image/anhminhhoa.png') }}" alt="Các thành viên UniClub cùng học tập và sáng tạo">
                <div class="home-art-caption"><span>✦ Marketing</span><span>✓ Kỹ năng mềm</span></div>
            </div>
            <span class="home-hero-orbit home-hero-orbit-one"></span>
            <span class="home-hero-orbit home-hero-orbit-two"></span>
        </section>

        <section class="home-profile-section">
            <div class="home-profile-heading">
                <div>
                    <h2><span>◎</span> Hồ sơ sinh viên &amp; Hoạt động CLB</h2>
                    <p>Đỗ Quang Minh · MSSV: 21084201 · Khoa Công Nghệ Thông Tin · Năm 4</p>
                </div>
                <span class="home-member-pill"><i></i> SINH VIÊN TÍCH CỰC 2024 - 2025</span>
            </div>

            <div class="home-profile-grid">
                <div class="home-activity-column">
                    <div class="home-quick-stats">
                        <article><span>◉ ĐÃ TẠO / QUẢN LÝ</span><strong>2 CLB</strong><small>Chủ nhiệm &amp; Trưởng ban</small></article>
                        <article><span>♣ ĐÃ THAM GIA</span><strong>5 CLB</strong><small>Chính thức &amp; CTV</small></article>
                        <article><span>✦ ĐIỂM RÈN LUYỆN</span><strong>+85 ĐRL</strong><small>Học kỳ hiện tại</small></article>
                        <article><span>▣ SỰ KIỆN CHECK-IN</span><strong>18 Sự kiện</strong><small>Tỷ lệ tham gia 95%</small></article>
                    </div>

                    <section class="home-club-group">
                        <div class="home-group-title"><strong>◎ CLB ĐANG ĐIỀU HÀNH &amp; QUẢN LÝ</strong><span>2 tổ chức</span></div>
                        <div class="home-managed-clubs">
                            <article>
                                <div><h3>CLB Công nghệ &amp; Kỹ năng</h3><span>Chủ nhiệm</span></div>
                                <p>Quy mô 450+ thành viên · Hoạt động định kỳ thứ 5</p>
                                <footer><i></i> Đang hoạt động <small>Mã: UC-TECH-2025</small></footer>
                            </article>
                            <article>
                                <div><h3>CLB AI &amp; Sáng tạo Trẻ</h3><span class="home-role-purple">Đồng sáng lập</span></div>
                                <p>Quản lý nội dung &amp; R&amp;D đồ án sinh viên</p>
                                <footer><i></i> Đang hoạt động <small>Mã: UC-AI-2024</small></footer>
                            </article>
                        </div>
                    </section>

                    <section class="home-club-group home-joined-group">
                        <div class="home-group-title"><strong>♣ CLB &amp; ĐỘI NHÓM ĐANG THAM GIA</strong><span>3 tổ chức</span></div>
                        <div class="home-joined-clubs">
                            <article><strong>CLB Tiếng Anh Forum</strong><span>Thành viên tích cực</span></article>
                            <article><strong>Đội TN Mùa hè Xanh</strong><span>Cộng tác viên</span></article>
                            <article><strong>CLB Truyền thông &amp; Báo chí</strong><span>Thành viên</span></article>
                        </div>
                    </section>
                </div>

                <aside class="home-student-card">
                    <span class="home-verified"><i></i> Tài khoản đã xác thực <span>⚙</span></span>
                    <div class="home-student-avatar"><span>♙</span><i>✓</i></div>
                    <h3>Đỗ Quang Minh</h3>
                    <span class="home-student-role">♙ Club Manager &amp; Sinh viên</span>
                    <a class="home-student-email" href="mailto:minh.do@uniclub.edu.vn">minh.do@uniclub.edu.vn</a>
                    <dl>
                        <div><dt>Mã số sinh viên:</dt><dd>21084201</dd></div>
                        <div><dt>Khoa:</dt><dd>Công nghệ Thông tin</dd></div>
                        <div><dt>Hạng thành viên:</dt><dd>Cán bộ Hội Xuất sắc</dd></div>
                    </dl>
                    <a class="home-profile-action" href="#">▧ &nbsp; Chỉnh sửa hồ sơ cá nhân</a>
                    <a class="home-profile-action home-profile-action-light" href="#">◴ &nbsp; Xem lịch sử check-in &amp; ĐRL</a>
                </aside>
            </div>
        </section>

        <section class="home-open-clubs">
            <div class="home-open-heading">
                <div>
                    <h2><span>♧</span> CLB đang mở đơn đăng ký</h2>
                    <p>Các câu lạc bộ, đội nhóm đang tuyển thành viên &amp; cộng tác viên cho nhiệm kỳ mới. Đăng ký ngay để tích lũy ĐRL và rèn luyện kỹ năng.</p>
                </div>
                <a href="#">Xem tất cả đơn tuyển <span>→</span></a>
            </div>

            <nav class="home-club-filters" aria-label="Lọc câu lạc bộ">
                <a class="is-active" href="#">▦ Tất cả (12)</a>
                <a href="#">⚙ Công nghệ &amp; Kỹ thuật</a>
                <a href="#">文 Ngoại ngữ &amp; Giao lưu</a>
                <a href="#">♡ Tình nguyện &amp; Xã hội</a>
                <a href="#">▧ Nghệ thuật &amp; Truyền thông</a>
            </nav>

            <div class="home-recruitment-grid">
                <article class="home-recruitment-card">
                    <div class="home-recruitment-art">
                        <img src="{{ asset('image/club-codestorm.svg') }}" alt="Minh họa câu lạc bộ công nghệ và lập trình">
                        <span class="home-recruit-status"><i></i> Đang mở đơn</span>
                        <span class="home-recruit-count">◷ Còn 3 ngày</span>
                        <span class="home-art-brand">UniClub</span>
                    </div>
                    <div class="home-recruitment-body">
                        <div class="home-recruitment-meta"><span>CÔNG NGHỆ</span><small>Hạn chót: 25/11/2025</small></div>
                        <h3>CLB Lập trình &amp; Giải thuật CodeStorm</h3>
                        <p>Tuyển CTV Ban Kỹ thuật (Web), AI và Ban Truyền thông tháng 9, nhiệm kỳ mới 2025.</p>
                        <div class="home-recruitment-info"><span>Đã nộp / Chỉ tiêu<strong>34 / 40 hồ sơ</strong></span><span>Quyền lợi ĐRL<strong>+10 ĐRL / Kỳ</strong></span></div>
                        <footer><span>Vòng 1: Form Online</span><a href="#">Đăng ký tham gia →</a></footer>
                    </div>
                </article>

                <article class="home-recruitment-card">
                    <div class="home-recruitment-art">
                        <img src="{{ asset('image/club-volunteer.svg') }}" alt="Minh họa đội sinh viên hoạt động tình nguyện">
                        <span class="home-recruit-status"><i></i> Đang mở đơn</span>
                        <span class="home-recruit-count">◷ Còn 5 ngày</span>
                        <span class="home-art-brand">UniClub</span>
                    </div>
                    <div class="home-recruitment-body">
                        <div class="home-recruitment-meta"><span class="home-tag-green">TÌNH NGUYỆN</span><small>Hạn chót: 28/11/2025</small></div>
                        <h3>Đội Sinh viên Tình nguyện Xung kích</h3>
                        <p>Tuyển CTV Chiến dịch Đông Ấm 2025 &amp; Ban Hậu cần - Đối ngoại các chương trình cộng đồng.</p>
                        <div class="home-recruitment-info"><span>Đã nộp / Chỉ tiêu<strong>52 / 60 hồ sơ</strong></span><span>Quyền lợi ĐRL<strong>+15 ĐRL / Kỳ</strong></span></div>
                        <footer><span>Phỏng vấn trực tiếp</span><a href="#">Đăng ký tham gia →</a></footer>
                    </div>
                </article>

                <article class="home-recruitment-card">
                    <div class="home-recruitment-art">
                        <img src="{{ asset('image/club-language.svg') }}" alt="Minh họa sinh viên giao lưu và học ngoại ngữ">
                        <span class="home-recruit-status"><i></i> Đang mở đơn</span>
                        <span class="home-recruit-count">◷ Còn 7 ngày</span>
                        <span class="home-art-brand">UniClub</span>
                    </div>
                    <div class="home-recruitment-body">
                        <div class="home-recruitment-meta"><span class="home-tag-blue">NGOẠI NGỮ</span><small>Hạn chót: 30/11/2025</small></div>
                        <h3>CLB Tranh biện &amp; Tiếng Anh DebateUni</h3>
                        <p>Tuyển thành viên Ban Học thuật, MC sự kiện và Ban Truyền thông cho năm học mới.</p>
                        <div class="home-recruitment-info"><span>Đã nộp / Chỉ tiêu<strong>28 / 35 hồ sơ</strong></span><span>Quyền lợi ĐRL<strong>+8 ĐRL / Kỳ</strong></span></div>
                        <footer><span>Teamwork &amp; Test</span><a href="#">Đăng ký tham gia →</a></footer>
                    </div>
                </article>
            </div>
        </section>

        <footer class="home-journey">
            <div>
                <h2>Bắt đầu hành trình phát triển<br> bản thân với UniClub</h2>
                <p>Kết nối cùng hơn 2.500 sinh viên toàn trường trong mạng lưới câu lạc bộ năng động.</p>
            </div>
            <div class="home-journey-mark"><span>UniClub OS</span><strong>♡</strong><small>2026 Ready</small></div>
            <div class="home-journey-links">
                <nav><a href="{{ route('home') }}">Trang chủ</a><a href="#">Lộ trình CLB</a><a href="#">Lịch sử tham gia</a></nav>
                <strong>UNICLUB CENTER</strong>
                <small>© 2026 UniClub</small>
            </div>
        </footer>
    </div>
@endsection
