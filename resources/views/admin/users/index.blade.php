@extends('layouts.admin')

@section('page-title', 'Quản lý người dùng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Danh sách người dùng</h3>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.users.search') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="Tìm kiếm theo tên hoặc email..." value="{{ $query ?? '' }}">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i> Tìm kiếm
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-{{ $user->isAdmin() ? 'danger' : 'info' }}">
                                {{ $user->isAdmin() ? 'Admin' : 'Khách hàng' }}
                            </span>
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success">Hoạt động</span>
                            @else
                                <span class="badge bg-secondary">Khóa</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Sửa
                            </a>
                            <form method="POST" action="{{ route('admin.users.toggle-active', $user->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-danger' : 'btn-success' }}">
                                    <i class="fas {{ $user->is_active ? 'fa-lock' : 'fa-unlock' }}"></i> {{ $user->is_active ? 'Khóa' : 'Kích hoạt' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="display: inline;" onsubmit="return confirm('Xóa người dùng này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Không có người dùng nào</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<nav class="mt-4">
    {{ $users->links('pagination::bootstrap-4') }}
</nav>
@endsection
