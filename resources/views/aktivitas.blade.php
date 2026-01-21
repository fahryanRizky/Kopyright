@extends('parent.parent')
@section('title', 'Aktivitas Login')

<style>
    body {
        background-color: #1a1a1a;
        color: #e0e0e0;
        font-family: Arial, sans-serif;
    }
    .con-1 {
        max-width: 800px;
        margin: 2rem auto;
        padding: 2rem;
        background-color: #2a2a2a;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .activity-card {
        background-color: #3a3a3a;
        border: 1px solid #4a4a4a;
        border-radius: 4px;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    .activity-title {
        color: #ffffff;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }
    .activity-value {
        color: #E9DCBE;
    }
    .table {
        background-color: #2a2a2a;
        color: #e0e0e0;
    }
    .table thead th {
        border-bottom: 2px solid #4a4a4a;
    }
    .table td, .table th {
        border-top: 1px solid #4a4a4a;
    }
</style>

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="container">
    <h2 class="mb-4 text-center">Aktivitas Login Pengguna</h2>
</div>

<div class="container">
    <div class="table-responsive p-2">
        <h3 class="mb-3">Riwayat Login</h3>
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Waktu Login</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($aktiv as $activity)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $activity->username }}</td>
                        <td>
                            @if ($activity->created_at)
                                {{ $activity->created_at->format('d-m-Y H:i:s') }}
                            @else
                                <span class="text-secondary">Tidak ada data waktu login</span>
                            @endif
                        </td>
                        <td>
                            @if ($activity->last_activity && now()->diffInMinutes($activity->last_activity) <= 5)
                                <span class="text-primary">Sedang aktif</span>
                            @else
                                <span class="text-secondary"> 
                                    {{ $activity->last_activity ? $activity->last_activity->diffForHumans() : 'Tidak Aktif' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection