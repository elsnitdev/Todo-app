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
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Công việc</th>
                        <th>Hạn chót</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Demo static -->
                    @forelse ($tasks as $task)
                        <tr>
                            <td>{{ $task->id }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->due_date }}</td>
                            <td>
                                @switch($task->status)
                                    @case(0)
                                        <span class="badge bg-secondary">Has not started yet</span>
                                    @break

                                    @case(1)
                                        <span class="badge bg-warning text-dark">In progress</span>
                                    @break

                                    @case(2)
                                        <span class="badge bg-success">Completed</span>
                                    @break

                                    @default
                                        <span class="badge bg-dark">Unknown</span>
                                @endswitch

                                {{-- <span class="badge bg-warning">{{ $task->status }}</span> --}}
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
            </div>
        </div>
    @endsection
