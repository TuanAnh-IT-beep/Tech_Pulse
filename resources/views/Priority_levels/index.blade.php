@extends('layout.master')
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
        <h2 class="mb-4 fw-bold">Priority Management</h2>
        <div class="main-container ">
            <div class="header-bar">
                <input type="text" class="search-input" placeholder="Tìm kiếm...">
                <a href="{{ route('priority_levels.create') }}" class="add-btn btn"><i class="fa-solid fa-plus"></i></a>
            </div>

            <div class="table-responsive">
                <table class="table table-custom">
                    <tr>
                        <th style="width: 5%;">STT</th>
                        <th style="width: 35%;">Priority Name</th>
                        <th style="width: 10%; text-align: center;">Actions</th>
                    </tr>
                    <tbody>
                        @foreach ($priority_levels as $priority_level)
                            <tr>
                                <td style="width: 5%;">{{ $loop->iteration }}</td>
                                <td style="width: 35%;">{{ $priority_level->Name }}</td>
                                <td style="width: 10%; text-align: center;">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-primary btn-edit">
                                            <a href="{{ route('priority_levels.edit', $priority_level->id) }}" class="text-white">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </a>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-delete"
                                            onclick="toggleModal('{{ route('priority_levels.destroy', $priority_level->id) }}')">
                                            <i class="fa-solid fa-trash-can text-white"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- xac nhan xoa --}}
            <div id="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
                style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;">

                <div
                    class="bg-white rounded-[2.5rem] p-8 md:p-12 shadow-2xl max-w-md w-full mx-4 text-center border border-gray-100 flex flex-col items-center">

                    <div class="flex justify-center mb-8">
                        <div class="bg-[#1e293b] w-20 h-20 rounded-full flex items-center justify-center shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 leading-tight mb-10">
                        Are You Sure You Want To Delete This Priority Level?
                    </h3>

                    <div class="flex flex-row justify-between gap-4 w-full">
                        <button type="button" onclick="toggleModal()"
                            class="flex-1 py-4 bg-[#c4c4c4] text-gray-800 font-bold text-lg rounded-full hover:bg-gray-400 transition-colors border-0">
                            Cancel
                        </button>
                        <form id="deleteForm" method="POST" action="" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full py-4 bg-[#ff2d20] text-white font-bold text-lg rounded-full hover:bg-red-700 shadow-md transition-all border-0">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
             <script>
            function toggleModal(actionUrl = null) {
                const modal = document.getElementById('deleteModal');
                const form = document.getElementById('deleteForm');

                if (modal.style.display === 'none' || modal.style.display === '') {
                    if (actionUrl) form.action = actionUrl;
                    modal.style.display = 'flex'; // Use flex to center the modal content
                } else {
                    modal.style.display = 'none';
                }
            }
        </script>
        @endsection

       
