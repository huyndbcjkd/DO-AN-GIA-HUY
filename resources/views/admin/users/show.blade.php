@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Chi tiết người dùng</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $user->id }}</p>
            <p><strong>Tên:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Số điện thoại:</strong> {{ $user->phone }}</p>
            <p><strong>Địa chỉ:</strong> {{ $user->address }}</p>
            <p><strong>Thành phố:</strong> {{ $user->city }}</p>
            <p><strong>Mã bưu điện:</strong> {{ $user->postal_code }}</p>
            <p><strong>Vai trò:</strong> {{ $user->role }}</p>
            <p><strong>Trạng thái:</strong> {{ $user->is_active ? 'Kích hoạt' : 'Khóa' }}</p>
        </div>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mt-3">Quay lại danh sách</a>
</div>
@endsection
