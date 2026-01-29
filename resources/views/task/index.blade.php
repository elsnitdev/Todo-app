@extends('task.layout')


@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong> Successsful!</strong> {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Danh sách công việc</h5>
            <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">+ Thêm Task</a>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('tasks.index') }}" class="row g-2 mb-3">
                {{-- Tìm kiếm --}}
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Tìm theo tên công việc..."
                        value="{{ request('q') }}">
                </div>

                {{-- Lọc theo trạng thái --}}
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                            Has not started yet
                        </option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                            In progress
                        </option>
                        <option value="2" {{ request('status') === '2' ? 'selected' : '' }}>
                            Completed
                        </option>
                    </select>
                </div>

                {{-- Sắp xếp theo ngày --}}
                <div class="col-md-3">
                    <select name="sort" class="form-select">
                        <option value="">-- Sắp xếp theo ngày tạo --</option>
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>
                            Mới nhất
                        </option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>
                            Cũ nhất
                        </option>
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Lọc
                    </button>
                </div>
            </form>

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Công việc</th>
                        <th>Hạn chót</th>
                        <th>Thời gian tạo</th>
                        <th>Người tạo</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Demo static -->
                    @forelse ($tasks as $task)
                        @php
                            $statusMap = [
                                0 => ['text' => 'Has not started yet', 'class' => 'secondary'],
                                1 => ['text' => 'In progress', 'class' => 'warning text-dark'],
                                2 => ['text' => 'Completed', 'class' => 'success'],
                            ];

                            $currentStatus = $statusMap[$task->status] ?? [
                                'text' => 'Unknown',
                                'class' => 'dark',
                            ];
                        @endphp
                        <tr>
                            <td>{{ $task->id }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->due_date }}</td>
                            <td>{{ $task->created_at->format('Y-m-d') }}</td>
                            <td>{{ $task->user->name }}</td>

                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-{{ $currentStatus['class'] }} dropdown-toggle"
                                        data-bs-toggle="dropdown">
                                        {{ $currentStatus['text'] }}
                                    </button>

                                    <ul class="dropdown-menu">
                                        @foreach ($statusMap as $status => $info)
                                            @if ($status !== $task->status)
                                                <li>
                                                    <a class="dropdown-item change-status" href="#"
                                                        data-status="{{ $status }}"
                                                        data-task-id="{{ $task->id }}">
                                                        {{ $info['text'] }}
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>

                            </td>
                            <td class="text-end">
                                <a href="{{ route('tasks.show', $task->id) }}"
                                    class="btn btn-sm btn-info text-white">Xem</a>
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                    style="display: inline-block"
                                    onsubmit="return confirm('do you sure to delete this task ?')">
                                    @csrf
                                    @method('DELETE')


                                    <button class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td> there have no task</td>
                        </tr>
                    @endforelse ($tasks as $task)


                </tbody>
            </table>
            <div>
                {{ $tasks->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
