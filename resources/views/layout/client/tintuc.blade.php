@php
    $homeNewsSections = [
        ['title' => 'TIN TỨC KHUYẾN MÃI', 'items' => $tinKM],
        ['title' => 'TIN HYUNDAI AN GIANG', 'items' => $tinHAGI],
        ['title' => 'TIN TỨC VÀ CHIA SẼ KINH NGHIỆM', 'items' => $tinCS],
    ];
@endphp

@foreach($homeNewsSections as $section)
<div class="container hyundai-normalfont home-news-section">
    <h3 class="hyundai-headFont home-news-heading">{{$section['title']}}</h3>
    <div class="home-news-grid">
        @foreach($section['items'] as $row)
            <article class="home-news-card">
                <a href="./tin-tuc/{{$row->slugName}}" class="home-news-thumb">
                    <img src="{{asset('upload/tintuc/' . $row->hinhAnh)}}" alt="{{$row->name}}">
                </a>
                <div class="home-news-body">
                    <a href="./tin-tuc/{{$row->slugName}}" class="home-news-title-link">
                        <h5 class="hyundai-headFont home-news-title">{{$row->name}}</h5>
                    </a>
                    <p class="home-news-desc">{{$row->moTa}}</p>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endforeach

@if(!empty($randomTin) && count($randomTin) > 0)
<div class="container hyundai-normalfont home-news-section home-ads-section">
    <div class="home-ads-grid">
        @foreach($randomTin as $row)
            @if ($row->isTinTuc == 1)
                <a href="./tin-tuc/{{$row->slugName}}" class="home-ads-item">
                    <img src="{{asset('upload/tintuc/' . $row->hinhAnh)}}" alt="{{$row->slugName}}">
                </a>
            @else
                <a href="./san-pham/{{$row->slugName}}" class="home-ads-item">
                    <img src="{{asset('upload/tinxe/' . $row->hinhAnh)}}" alt="{{$row->slugName}}">
                </a>
            @endif
        @endforeach
    </div>
</div>
@endif