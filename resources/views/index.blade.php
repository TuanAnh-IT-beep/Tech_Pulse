@extends('layout.master')
@section('main_content')
    <style>
        .dashboard-title {
            font-weight: bold;
            font-size: 2.5rem;
            margin-bottom: 30px;
        }

        /* Style chung cho các thẻ thống kê nhỏ */
        .stat-card {
            border-radius: 15px;
            padding: 20px;
            color: black;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            font-size: 3rem;
            opacity: 0.8;
        }

        .stat-info {
            text-align: right;
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: bold;
            margin-bottom: 0;
            line-height: 1;
        }

        .stat-label {
            font-size: 1rem;
            font-weight: bold;
        }

        /* Màu sắc cụ thể cho từng thẻ */
        .card-user {
            background-color: #4ade80;
        }

        /* Xanh lá */
        .card-blog {
            background-color: #f87171;
        }

        /* Đỏ hồng */
        .card-category {
            background-color: #38bdf8;
        }

        /* Xanh dương */

        /* Style cho thẻ Blog Rate */
        .blog-rate-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            height: 100%;
            /* Để cao bằng biểu đồ */
        }

        .blog-rate-header {
            background-color: #ef4444;
            /* Màu đỏ */
            color: black;
            text-align: center;
            padding: 10px;
            font-weight: bold;
        }

        .blog-rate-body {
            padding: 20px;
            min-height: 300px;
            /* Chiều cao tối thiểu */
        }

        /* Style cho thẻ Income Statistics */
        .income-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .income-header {
            background-color: #eab308;
            /* Màu vàng */
            color: black;
            text-align: center;
            padding: 10px;
            font-weight: bold;
        }

        .income-body {
            padding: 20px;
        }
    </style>
    <div class="container-fluid">
        <h1 class="dashboard-title">Dashboard</h1>
        <div class="row g-4">
                    <div class="col">
                        <div class="stat-card card-user">
                            <i class="fa-solid fa-users stat-icon"></i>
                            <div class="stat-info">
                                <p class="stat-number">0</p>
                                <p class="stat-label">User</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="stat-card card-blog">
                            <i class="fa-solid fa-paper-plane stat-icon" style="transform: rotate(-15deg);"></i>
                            <div class="stat-info">
                                <p class="stat-number">0</p>
                                <p class="stat-label">Blog</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="stat-card card-category">
                            <span class="stat-icon fw-bold">C</span>
                            <div class="stat-info">
                                <p class="stat-number">0</p>
                                <p class="stat-label">Category</p>
                            </div>
                        </div>
                    </div>
                </div>

    </div>
@endsection
