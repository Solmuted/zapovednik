@extends('layouts.admin')
@section('page-title', 'Логи входов')
@section('content')
<div class="admin-table">
    <table class="table">
        <thead>
            <tr><th>#</th><th>Пользователь</th><th>Email</th><th>IP адрес</th><th>Браузер</th><th>Время</th></tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr>
                <td style="color:#888;">{{ $log->id }}</td>
                <td style="font-weight:500;">{{ $log->user->name ?? '—' }}</td>
                <td style="color:#888;">{{ $log->user->email ?? '—' }}</td>
                <td><code style="background:#f0f4f0; padding:2px 8px; border-radius:4px; font-size:12px;">{{ $log->ip }}</code></td>
                <td style="font-size:12px; color:#888;">{{ Str::limit($log->user_agent, 45) }}</td>
                <td style="color:#888; font-size:13px;">{{ $log->created_at->format('d.m.Y H:i:s') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Нет записей</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection