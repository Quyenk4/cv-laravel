<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CvController extends Controller
{
    public function index()
    {
        // Dữ liệu mẫu — sau này bạn có thể thay bằng DB
        $cv = [
            'avatar' => 'storage/avatar.jpg',
            'name' => 'Võ Văn Quyền',
            'birth' => '17/09/2004',
            'email' => '22t1020725@husc.edu.vn',
            'phone' => '0326 877 817',
            'location' => 'Thôn Vạn Hạ Lang, xã Đan Điền, Thành Phố Huế',

            // Tóm tắt
            'summary' => 'Sinh viên năm 4 ngành CNTT, đam mê lập trình web. 
                          Có định hướng trở thành Web Developer chuyên nghiệp, sẵn sàng học hỏi và tích lũy kinh nghiệm thực tế.',

            // Kỹ năng
            'skills' => [
                'Ngôn ngữ: HTML, CSS, JavaScript, PHP',
                'Cơ sở dữ liệu: MySQL',
                'Framework: Laravel',
                'Công cụ: Git, GitHub, VS Code'
            ],

            // Liên kết
            'links' => [
                ['name' => 'Github', 'url' => 'https://github.com/Quyenk4'],
                ['name' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/quy%E1%BB%81n-v%C3%B5-v%C4%83n-138364387/'],
               
            ],

            // Kinh nghiệm
            'experiences' => [
                [
                    'role' => 'Project cá nhân',
                    'company' => 'Tự học & thực hành',
                    'period' => '2024 - Nay',
                    'desc' => [
                        'Xây dựng các project nhỏ bằng PHP/Laravel: quản lý sách thư viện, website giới thiệu cá nhân, ...',
                        
                        'Sử dụng Git/GitHub để quản lý phiên bản và teamwork.'
                    ]
                ]
            ],

            // Học vấn
            'education' => [
                [
                    'degree' => 'Chuyên ngành Công nghệ phần mềm',
                    'school' => 'Trường Đại học Khoa học - Đại học Huế',
                    'period' => '2022 - Nay',
                    'desc' => 'Sinh viên năm 4, định hướng phát triển Web Developer chuyên nghiệp.'
                ]
            ],

            // Mục tiêu nghề nghiệp
            'goals' => [
                'Ngắn hạn: Hoàn thành kỳ thực tập, học hỏi quy trình làm việc tại doanh nghiệp, nâng cao kỹ năng lập trình.',
                'Dài hạn: Trở thành Web Developer/Fullstack Developer, có thể đảm nhiệm các dự án thực tế từ frontend đến backend.'
            ],

            // Sở thích
            'hobbies' => [
                'Tìm hiểu công nghệ web mới và framework hiện đại.',
                'Đọc sách về công nghệ và phát triển bản thân.',
                'Tham gia cộng đồng lập trình viên, chia sẻ kiến thức.',
                'Chơi thể thao: bóng đá, game.'
            ]
        ];

        return view('cv', compact('cv'));
    }
}
