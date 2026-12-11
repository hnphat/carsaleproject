@extends('layout.client.index')
@section('title')
    Đặt hẹn dịch vụ - Hyundai An Giang
@endsection
@section('local_css')
<style>
    .dh-landing {
        background-color: #ffffff;
        color: #1f2937;
    }

    /* Hero Section */
    .dh-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(
            180deg,
            #eef4fa 0%,
            #e3edf7 58%,
            #d6d3cb 62%,
            #e8e4dc 100%
        );
        padding: 56px 0 48px;
    }

    .dh-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            rgba(239, 244, 249, 0.98) 0%,
            rgba(239, 244, 249, 0.92) 42%,
            rgba(239, 244, 249, 0.25) 68%,
            rgba(239, 244, 249, 0) 100%
        );
        pointer-events: none;
        z-index: 1;
    }

    .dh-hero-inner {
        position: relative;
        z-index: 2;
    }

    .dh-eyebrow {
        font-size: 0.9rem;
        letter-spacing: 0.04em;
        color: #2b3440;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .dh-title {
        font-size: 2.35rem;
        line-height: 1.22;
        color: #002c5f;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .dh-subtitle {
        font-size: 0.98rem;
        line-height: 1.6;
        color: #4b5563;
        max-width: 440px;
        margin-bottom: 24px;
    }

    .dh-btn-primary {
        display: inline-block;
        background-color: #002c5f;
        color: #ffffff !important;
        font-size: 0.9rem;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        padding: 11px 30px;
        border-radius: 999px;
        text-decoration: none !important;
        transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 6px 16px rgba(0, 44, 95, 0.2);
    }

    .dh-btn-primary:hover {
        background-color: #00408a;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(0, 44, 95, 0.28);
    }

    .dh-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 22px;
        margin-top: 20px;
    }

    .dh-badge-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        color: #2b3440;
    }

    .dh-badge-icon {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 1.5px solid #002c5f;
        color: #002c5f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.65rem;
        flex-shrink: 0;
    }

    .dh-hero-car-wrap {
        position: relative;
        text-align: center;
    }

    .dh-hero-car {
        width: 100%;
        max-width: 560px;
        height: auto;
        object-fit: contain;
        filter: drop-shadow(0 18px 22px rgba(15, 23, 42, 0.28));
    }

    /* Zalo OA Section */
    .dh-zalo-section {
        background-color: #ffffff;
        padding: 56px 0 64px;
        text-align: center;
    }

    .dh-zalo-heading {
        font-size: 1.65rem;
        color: #1e293b;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .dh-zalo-desc {
        max-width: 720px;
        margin: 0 auto 26px;
        font-size: 0.98rem;
        line-height: 1.65;
        color: #4b5563;
    }

    .dh-btn-zalo {
        display: inline-block;
        background-color: #006d9c;
        color: #ffffff !important;
        font-size: 0.9rem;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        padding: 12px 32px;
        border-radius: 999px;
        text-decoration: none !important;
        transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 6px 16px rgba(0, 109, 156, 0.22);
    }

    .dh-btn-zalo:hover {
        background-color: #00587e;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(0, 109, 156, 0.3);
    }

    .dh-qr-wrapper {
        margin-top: 26px;
        display: flex;
        justify-content: center;
    }

    .dh-qr-card {
        background: #f4f7fb;
        border: 1.5px solid #d7e2ef;
        border-radius: 14px;
        padding: 18px;
        width: 240px;
        box-shadow: 0 10px 26px rgba(0, 44, 95, 0.08);
    }

    .dh-qr-img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 8px;
        background: #ffffff;
    }

    .dh-qr-caption {
        margin-top: 12px;
        margin-bottom: 0;
        font-size: 0.85rem;
        color: #002c5f;
        line-height: 1.4;
    }

    @media (max-width: 991.98px) {
        .dh-hero {
            padding: 40px 0 36px;
        }
        .dh-hero::before {
            background: rgba(239, 244, 249, 0.85);
        }
        .dh-title {
            font-size: 1.85rem;
        }
        .dh-hero-car-wrap {
            margin-top: 28px;
        }
    }

    @media (max-width: 575.98px) {
        .dh-title {
            font-size: 1.55rem;
        }
        .dh-zalo-heading {
            font-size: 1.3rem;
        }
        .dh-badges {
            gap: 14px;
        }
    }
</style>
@endsection

@section('content')
<div class="dh-landing">
    <!-- Hero Banner -->
    <section class="dh-hero">
        <div class="container dh-hero-inner">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <p class="dh-eyebrow hyundai-boldfont">
                        CHỦ ĐỘNG ĐẶT HẸN – AN TÂM TRÊN MỌI HÀNH TRÌNH
                    </p>
                    <h1 class="dh-title hyundai-headFont">
                        ĐẶT HẸN DỊCH VỤ VỚI<br>
                        HYUNDAI AN GIANG
                    </h1>
                    <p class="dh-subtitle hyundai-normalfont">
                        Đội ngũ chuyên gia Hyundai luôn sẵn sàng đồng hành, chăm sóc
                        và phục vụ chiếc xe của bạn.
                    </p>
                    <a href="#dat-hen-zalo" class="dh-btn-primary hyundai-boldfont">
                        ĐẶT HẸN NGAY
                    </a>

                    <div class="dh-badges hyundai-normalfont">
                        <div class="dh-badge-item">
                            <span class="dh-badge-icon"><i class="fas fa-check"></i></span>
                            <span>Chăm sóc tận tâm</span>
                        </div>
                        <div class="dh-badge-item">
                            <span class="dh-badge-icon"><i class="fas fa-check"></i></span>
                            <span>Uy tín chuyên nghiệp</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="dh-hero-car-wrap">
                        <img src="{{ asset('upload/tinxe/hyundai-custin-png.png') }}"
                             alt="Hyundai Custin - Đặt hẹn dịch vụ Hyundai An Giang"
                             class="dh-hero-car">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Zalo OA Booking Section -->
    <section id="dat-hen-zalo" class="dh-zalo-section">
        <div class="container">
            <h2 class="dh-zalo-heading hyundai-headFont">
                ĐẶT HẸN TRỰC TUYẾN DỄ DÀNG QUA ZALO OA
            </h2>
            <p class="dh-zalo-desc hyundai-normalfont">
                Quý khách hàng có nhu cầu làm dịch vụ bảo dưỡng, sửa chữa xe Hyundai, vui lòng đặt hẹn với chúng tôi
                bằng cách ấn nút <strong class="hyundai-boldfont">“Đặt hẹn qua Zalo OA”</strong>,
                <strong class="hyundai-boldfont">quét mã QR</strong> hoặc chat với nhân viên của Hyundai An Giang
                để được hỗ trợ đặt hẹn nhanh nhất!
            </p>

            <a href="https://zalo.me/0869505020"
               target="_blank"
               rel="noopener noreferrer"
               class="dh-btn-zalo hyundai-boldfont">
                ĐẶT HẸN QUA ZALO OA
            </a>

            <div class="dh-qr-wrapper">
                <div class="dh-qr-card">
                    <img src="{{ asset('images/QR.jpg') }}"
                         alt="Mã QR Zalo OA Hyundai An Giang"
                         class="dh-qr-img">
                    <p class="dh-qr-caption hyundai-boldfont">
                        Mã QR Zalo OA<br>của Hyundai An Giang
                    </p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('local_script')
<script>
    $(document).ready(function () {
        $('a[href="#dat-hen-zalo"]').on('click', function (e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: $('#dat-hen-zalo').offset().top - 20
            }, 500);
        });
    });
</script>
@endsection
