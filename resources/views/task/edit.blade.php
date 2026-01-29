@extends('task.layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">✏️ Sửa công việc</h5>
                </div>
                <div class="card-body">
                    <form action={{ route('tasks.update', $task->id) }} method="POST" novalidate>
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="title" class="form-label">Tên công việc</label>
                            <input type="text" name="title" id="title" class="form-control"
                                value="{{ old('title', $task->title) }}">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Mô tả</label>
                            <textarea class="form-control" name="description" id="description" rows="3">{{ old('description', $task->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="due_date" class="form-label">Hạn chót</label>
                            <input type="date" name="due_date" class="form-control" id="due_date"
                                value={{ $task->due_date }}>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Trạng thái</label>
                            <select id="status" name="status" class="form-select">
                                <option value="0" @if ($task->status == 0) selected @endif>Has not started yet
                                </option>
                                <option value="1" @if ($task->status == 1) selected @endif>In progress
                                </option>
                                <option value="2" @if ($task->status == 2) selected @endif>Completed</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">⬅ Quay lại</a>
                            <button type="submit" class="btn btn-success">✔ Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
