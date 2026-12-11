@extends('layout.client.index')
@section('title')
    {{$tinXe->name}}
@endsection
@section('image_thumbnail')
    <!-- Facebook -->
    <meta property="og:title" content="{{$tinXe->name}}" />
    <meta property="og:description" content="{{$tinXe->moTa}}" />
    <meta property="og:image" content="{{asset('/upload/tinxe/'.$tinXe->hinhAnh)}}" />
    <meta property="og:url" content="{{url()->current()}}" />
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Hyundai An Giang" />
    <!-- Zalo -->
    <meta name="zalo:title" content="{{$tinXe->name}}">
    <meta name="zalo:description" content="{{$tinXe->moTa}}">
    <meta name="zalo:image" content="{{asset('/upload/tinxe/'.$tinXe->hinhAnh)}}">
    <meta name="zalo:url" content="{{url()->current()}}">
@endsection
@section('local_css')
<style>
    .color-selector-wrap {
        margin-bottom: 14px;
    }
    .color-list {
        list-style-type: none;
        margin: 8px 0 0;
        padding: 0;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .color-item {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px 6px 8px;
        border: 1px solid #d9d9d9;
        background-color: #ffffff;
        cursor: pointer;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        user-select: none;
    }
    .color-item:hover {
        border-color: #9ca3af;
    }
    .color-item.active {
        border-color: #b91c1c;
    }
    .color-item.active::after {
        content: "";
        position: absolute;
        right: 0;
        bottom: 0;
        width: 18px;
        height: 18px;
        background-color: #dc2626;
        clip-path: polygon(100% 0, 0 100%, 100% 100%);
    }
    .color-item .color-check {
        display: none;
        position: absolute;
        right: 2px;
        bottom: 1px;
        z-index: 2;
        color: #ffffff;
        font-size: 9px;
        line-height: 1;
    }
    .color-item.active .color-check {
        display: block;
    }
    .color-item img.carcolor {
        width: 58px;
        height: auto;
        object-fit: contain;
        display: block;
    }
    .color-item .color-name {
        font-size: 0.95rem;
        color: #4b5563;
        white-space: nowrap;
    }
    .color-item.active .color-name {
        color: #b91c1c;
        font-weight: 600;
    }
</style>
@endsection
@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb hyundai-headFont">
            <li class="breadcrumb-item"><a href="./">Trang chủ</a></li>
            <li class="breadcrumb-item">Sản phẩm</li>
            <li class="breadcrumb-item active" aria-current="page">{{$tinXe->name}}</li>
        </ol>
    </nav>
   <div class="hyundai-normalfont">
        <div class="row">
            <div class="col-md-8">
                <img id="mauxeshow" class="carimage" src="{{asset('upload/xe/' . $tinXe->xe->hinhAnh)}}" alt="{{$tinXe->xe->name}}">
                <!-- <h5 class="text-center"><img class="carcolor" src="{{asset('')}}/images/car/360.png" alt="Demo car"></h5> -->
            </div>
            <div class="col-md-4">
                <h3><strong>{{$tinXe->name}}</strong></h3>
                <h4><strong>Giá xe: <span class="text-danger">{{number_format($tinXe->xe->giaBan)}}</span></strong></h4>
                <div class="color-selector-wrap">
                    <h4><strong>Màu sắc:</strong></h4>
                    <ul class="color-list">
                        @foreach($tinXe->xe->mau as $row)
                            <li class="color-item {{ $loop->first ? 'active' : '' }}" data-anhmau="{{asset('upload/mauxe/' . $row->hinhAnh)}}">
                                <img class="carcolor" src="{{asset('upload/mauxe/' . $row->hinhAnh)}}" alt="{{$row->tenMau}}">
                                <span class="color-name">{{$row->tenMau}}</span>
                                <span class="color-check"><i class="fas fa-check"></i></span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <h5><strong>Kiểu dáng: </strong>{{$tinXe->xe->loaiXe}}</h5>
                <h5><strong>Hộp số: </strong>{{$tinXe->xe->hopSo}}</h5>
                <h5><strong>Nhiên liệu: </strong>{{$tinXe->xe->nhienLieu}}</h5>
                <h5><strong>Số chỗ: </strong>{{$tinXe->xe->choNgoi}}</h5>
                <p class="text-center"><button class="btn btn-info" data-toggle="modal" data-target="#modalBaoGia">Nhận báo giá</button> &nbsp;
                <a href="tel:0868505050"><button class="btn btn-outline-danger">Gọi ngay</button></a></p>
                <button class="btn btn-warning" data-toggle="modal" data-target="#modalDangKyLaiThu" style="width:100%;">Đăng ký lái thử</button>
            </div>
        </div>
        <div class="row text-justify">
            <h2><strong>CHI TIẾT XE</strong></h2>
            <div id="tinTucVeXe">
                <a href="{{asset('upload/tinxe/thongsokythuat/' . $tinXe->thongSoKyThuat)}}" class="btn btn-primary clearfix" target="_blank">
                    THÔNG SỐ KỸ THUẬT
                </a> <br/><br/>
                {!! $tinXe->content !!}
            </div>
        </div>
   </div>
</div>
@endsection
@section('local_script')
<script>
    $(document).ready(function () {
        $(document).on('click', '.color-item', function () {
            var srcImage = $(this).data('anhmau');
            if (srcImage) {
                $('#mauxeshow').attr('src', srcImage);
            }
            $('.color-item').removeClass('active');
            $(this).addClass('active');
        });
    });
</script>
@endsection