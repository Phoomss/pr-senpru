@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-calendar-alt me-2"></i>จัดการกิจกรรม</h2>
            <a href="{{ route('activities.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>เพิ่มกิจกรรมใหม่
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>รายการกิจกรรม</h5>
            </div>
            <div class="card-body">
                @if($activities->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ชื่อกิจกรรม</th>
                                <th>วันที่จัดกิจกรรม</th>
                                <th class="text-end">การจัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activities as $activity)
                            <tr>
                                <td>{{ $activity->title_th }}</td>
                                <td>{{ $activity->activity_date ? \Carbon\Carbon::parse($activity->activity_date)->format('d/m/Y') : '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('activities.edit', $activity->activity_id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit me-1"></i>แก้ไข
                                    </a>
                                    <form action="{{ route('activities.destroy', $activity->activity_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบกิจกรรมนี้?')">
                                            <i class="fas fa-trash me-1"></i>ลบ
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">ยังไม่มีกิจกรรม</h4>
                    <p class="text-muted">คลิกที่ปุ่ม "เพิ่มกิจกรรมใหม่" เพื่อสร้างกิจกรรมแรกของคุณ</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
