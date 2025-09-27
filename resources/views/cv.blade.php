<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>CV - {{ $cv['name'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .cv-container {
            max-width: 900px;
            margin: 20px auto;
            display: flex;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background: #fff;
        }

        .cv-sidebar {
            width: 310px;
            background: #333;
            color: #fff;
            padding: 20px;
        }

        .cv-sidebar img {
            width: 70%;
            border-radius: 8px;
            margin: 0 auto 20px auto;
            display: block;
        }

        .cv-sidebar h2 {
            font-size: 25px;
            margin-bottom: 5px;
            text-align: center;
        }

        .cv-sidebar .title {
            font-size: 18px;
            color: #ffcc00;
            margin-bottom: 20px;
            text-align: center;
        }

        .cv-section-title {
            font-weight: 600;
            font-size: 22px;
            margin: 20px 0 10px;
            border-bottom: 2px solid #ffcc00;
            display: inline-block;
            padding-bottom: 2px;
        }

        /* Thông tin cá nhân */
        .cv-sidebar p {
            font-size: 14px;
            margin: 6px 0;
            display: flex;
            align-items: center;
        }

        .cv-sidebar p span {
            font-size: 16px;
            margin-right: 8px;
        }

        /* Kỹ năng */
        .cv-sidebar ul {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }

        .cv-sidebar ul li {
            background: #444;
            padding: 6px 10px;
            margin-bottom: 6px;
            border-radius: 4px;
            font-size: 14px;
            color: #fff;
            display: flex;
            align-items: center;
        }

        .cv-sidebar ul li::before {
            content: "✓";
            color: #ffcc00;
            margin-right: 8px;
        }

        /* Links */
        .cv-sidebar a {
            color: #ffcc00;
            text-decoration: none;
            font-size: 14px;
        }

        .cv-sidebar a:hover {
            text-decoration: underline;
        }

        /* Main content */
        .cv-main {
            flex: 1;
            padding: 20px 30px;
            
        }

        .cv-main h3 {
            font-size: 15px;
            font-weight: bold;
        }

        .small-text {
            color: #666;
            font-size: 15px;
        }

        .link-icon {
            margin-right: 6px;
            font-size: 1rem;
            vertical-align: middle;
        }

        /* Màu thương hiệu */
        .github-icon {
            color: #000000;
            /* đen */
        }

        .linkedin-icon {
            color: #0077b5;
            /* xanh LinkedIn */
        }
    </style>
</head>

<body>

    <div class="cv-container">
        <!-- Sidebar -->
        <div class="cv-sidebar">
            <img src="{{ asset($cv['avatar']) }}" alt="Avatar" class="img-fluid">

            <h2>{{ $cv['name'] }}</h2>
            <div class="title">{{ $cv['birth'] }}</div>

            <!-- Thông tin cá nhân -->
            <div class="cv-section-title">Thông tin cá nhân</div>
            <p><span>📧</span>{{ $cv['email'] }}</p>
            <p><span>📞</span>{{ $cv['phone'] }}</p>
            <p><span>📍</span>{{ $cv['location'] }}</p>

            <!-- Kỹ năng -->
            <div class="cv-section-title">Kỹ năng</div>
            <ul>
                @foreach ($cv['skills'] as $skill)
                <li>{{ $skill }}</li>
                @endforeach
            </ul>

            <!-- Links -->
            <div class="cv-section-title">Liên kết</div>
            @foreach ($cv['links'] as $link)
            <p>
                @if (Str::contains(strtolower($link['name']), 'github'))
                <i class="fab fa-github link-icon"></i>
                @elseif (Str::contains(strtolower($link['name']), 'linkedin'))
                <i class="fab fa-linkedin link-icon"></i>
                @endif
                <a href="{{ $link['url'] }}" target="_blank">{{ $link['name'] }}</a>
            </p>
            @endforeach
        </div>



        <!-- Main -->
        <div class="cv-main">
            <div class="cv-section-title">Tóm tắt</div>
            <p>{{ $cv['summary'] }}</p>

            <div class="cv-section-title">Kinh nghiệm</div>
            @foreach ($cv['experiences'] as $exp)
            <h3>{{ $exp['role'] }} - {{ $exp['company'] }}</h3>
            <p class="small-text">{{ $exp['period'] }}</p>
            <ul>
                @foreach ($exp['desc'] as $desc)
                <li>{{ $desc }}</li>
                @endforeach
            </ul>
            @endforeach

            <div class="cv-section-title">Học vấn</div>
            @foreach ($cv['education'] as $edu)
            <h3>{{ $edu['degree'] }}</h3>
            <p class="small-text">{{ $edu['school'] }} | {{ $edu['period'] }}</p>
            <p>{{ $edu['desc'] }}</p>
            @endforeach

            <!-- Mục tiêu nghề nghiệp -->
            <div class="cv-section-title">Mục tiêu nghề nghiệp</div>
            <ul>
                @foreach ($cv['goals'] as $goal)
                <li>{{ $goal }}</li>
                @endforeach
            </ul>

            <!-- Sở thích -->
            <div class="cv-section-title">Sở thích</div>
            <ul>
                @foreach ($cv['hobbies'] as $hobby)
                <li>{{ $hobby }}</li>
                @endforeach
            </ul>
        </div>
    </div>

</body>

</html>