{{-- @extends('layout.master')
<style>
    .main-container {
        max-width: 900px;
        background-color: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        min-height: 500px;
    }

    .header-bar {
        background-color: #b23a3a;
        /* Màu đỏ đô */
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .search-input {
        width: 300px;
        border-radius: 50px;
        border: none;
        padding: 5px 15px;
    }

    .add-btn {
        color: white;
        font-size: 24px;
        text-decoration: none;
    }

    .table-custom {
        margin-bottom: 0;
    }

    .table-custom th,
    .table-custom td {
        vertical-align: middle;
        border-right: 1px solid #dee2e6;
        padding: 15px;
    }

    .table-custom td:last-child {
        border-right: none;
    }

    .btn-action {
        border-radius: 15px;
        padding: 5px 20px;
        border: none;
        color: #444;
        background-color: #e0e0e0;
    }

    .btn-edit:hover {
        background-color: #484b4e;
    }

    .btn-delete:hover {
        background-color: #726868;
    }
</style>
@section('main_content')
    <div class="container">
        <h2 class="mb-4 fw-bold">Category Management</h2>
        <div class="main-container ">
            <div class="header-bar">
                <input type="text" class="search-input" placeholder="Tìm kiếm...">
                <a href="{{ route('categories.create') }}" class="add-btn btn"><i class="fa-solid fa-plus"></i></a>
            </div>

            <div class="table-responsive">
                <table class="table table-custom">
                    <tr>
                        <th style="width: 5%;">STT</th>
                        <th style="width: 35%;">Category Name</th>
                        <th style="width: 10%; text-align: center;">Actions</th>
                    </tr>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td style="width: 5%;">{{ $loop->iteration }}</td>
                                <td style="width: 35%;">{{ $category->Name }}</td>
                                <td style="width: 10%; text-align: center;">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-primary btn-edit">
                                            <a href="{{ route('categories.edit', $category->id) }}" class="text-white">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </a>
                                        </button>
                                        <form method="POST" action="{{ route('categories.destroy', $category->id) }}" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger  btn-delete">
                                                <a class="text-white">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </a>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endsection --}}
