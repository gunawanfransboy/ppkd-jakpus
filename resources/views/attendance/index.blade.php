@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $title ?? 'Data Attendance' }}</h5>

                    {{-- Alert Messages --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="mb-3" align="right">
                        <a href="{{ route('attendance.create') }}" class="btn btn-primary btn-sm">Create New Attendance</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Student Name</th>
                                    <th>Date</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Status In</th>
                                    <th>Status Out</th>
                                    <th>Note</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($attendances as $attendance)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $attendance->student->name ?? 'N/A' }}</td>
                                        <td>{{ date('d-M-Y', strtotime($attendance->date)) }}</td>
                                        <td>{{ $attendance->check_in ?? '-' }}</td>
                                        <td>{{ $attendance->check_out ?? '-' }}</td>
                                        <td>
                                            @if($attendance->status_in == 'hadir')
                                                <span class="badge bg-success">Hadir</span>
                                            @elseif($attendance->status_in == 'sakit')
                                                <span class="badge bg-warning">Sakit</span>
                                            @elseif($attendance->status_in == 'izin')
                                                <span class="badge bg-info">Izin</span>
                                            @elseif($attendance->status_in == 'alpa')
                                                <span class="badge bg-danger">Alpa</span>
                                            @else
                                                <span class="badge bg-secondary">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($attendance->status_out == 'pulang')
                                                <span class="badge bg-success">Pulang</span>
                                            @elseif($attendance->status_out == 'bolos')
                                                <span class="badge bg-danger">Bolos</span>
                                            @elseif($attendance->status_out == 'izin pulang cepat')
                                                <span class="badge bg-info">Izin Pulang Cepat</span>
                                            @else
                                                <span class="badge bg-secondary">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $attendance->note ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('attendance.edit', $attendance->id) }}"
                                                class="btn btn-primary btn-sm mb-1">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('attendance.destroy', $attendance->id) }}"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm mb-1 delete-btn"
                                                    onclick="return confirm('Are you sure you want to delete this attendance?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            Data Attendance is Empty
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection