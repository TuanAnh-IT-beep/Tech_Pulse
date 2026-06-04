@extends('layout.master')
<style>
.main-card {
            max-width: 700px;
            background-color: white;
            border-radius: 25px; /* Bo góc lớn cho khung trắng */
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            
        }

        .header-red {
            background-color: #b23a3a; /* Màu đỏ đô */
            height: 60px;
            width: 100%;
        }

        .form-content {
            padding: 40px 60px;
        }

        .form-label-custom {
            font-weight: bold;
            font-size: 1.1rem;
            min-width: 120px;
        }

        .input-custom {
            background-color: #e9ecef; /* Màu xám nhạt cho ô nhập */
            border: none;
            border-radius: 15px;
            padding: 10px 20px;
        }

        .input-custom:focus {
            background-color: #dee2e6;
            box-shadow: none;
            outline: none;
        }

        .btn-add {
            background-color: #4a4a4a; /* Màu nút xám đậm */
            color: white;
            border-radius: 20px;
            padding: 8px 35px;
            border: none;
            font-weight: bold;
            float: right;
            transition: background 0.3s;
        }

        .btn-add:hover {
            background-color: #333333;
            color: white;
        }

        .form-group-custom {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
        }
    </style>
@section('main_content')
<div class="container">
    <h2 class="mb-4 fw-bold">Priority Management</h2>
    <div class="main-card">
        <div class="header-red"></div>
        <div class="form-content">
                <form method="POST" action="{{ route('priority_levels.update', $priority_level->id) }}">
                    @csrf
                    @method('PUT')
                <div class="form-group-custom">
                    <label class="form-label-custom mt-1" for="Name">Name:</label>
                    <input type="text" class="form-control input-custom" id="name" name="Name" placeholder="Enter priority name" value="{{ $priority_level->Name }}">
                </div>
                <div class="clearfix mt-4">
                    <button type="submit" class="btn btn-add btn-primary">Update</button>
                </div>  
            </form>
        </div>
    </div>
</div>
@endsection
