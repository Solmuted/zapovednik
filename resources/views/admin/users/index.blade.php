@extends('layouts.admin')
@section('page-title', 'Пользователи')
@section('content')
<div class="admin-table">
    <table class="table">
        <thead>
            <tr><th>Аватар</th><th>Имя</th><th>Email</th><th>Роль</th><th>Дата</th><th>Действия</th></tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>
                    <div style="width:36px; height:36px; border-radius:50%; background:#2d5a1b; color:#a8d878; display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:500;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </td>
                <td style="font-weight:500;">{{ $user->name }}</td>
                <td style="color:#888;">{{ $user->email }}</td>
                <td>
                    <span class="badge-status" style="background:{{ $user->role === 'admin' ? '#fef3c7' : '#f0f7e8' }}; color:{{ $user->role === 'admin' ? '#92400e' : '#1a3a0f' }}; border:1px solid {{ $user->role === 'admin' ? '#fcd34d' : '#97c459' }};">
                        {{ $user->role === 'admin' ? 'Админ' : 'Пользователь' }}
                    </span>
                </td>
                <td style="color:#888;">{{ $user->created_at->format('d.m.Y') }}</td>
                <td>
                    <form action="{{ route('admin.users.toggle', $user) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn-edit">{{ $user->role === 'admin' ? 'Снять' : 'Сделать админом' }}</button>
                    </form>
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn-delete" onclick="return confirm('Удалить?')">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection