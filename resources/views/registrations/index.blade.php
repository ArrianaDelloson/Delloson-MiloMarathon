@extends('registrations.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">🏃 Marathon Participants</h2>
    <a href="{{ route('register') }}" class="btn btn-primary">+ Register Now</a>
</div>

{{-- Search Bar --}}
<form action="{{ route('registrations.search') }}" method="GET" class="mb-4">
    <div class="input-group">
        <input type="text" name="query" class="form-control"
            placeholder="Search by name, email, or category..."
            value="{{ $query ?? '' }}">
        <button class="btn btn-primary" type="submit">Search</button>
        <a href="{{ route('registrations.index') }}" class="btn btn-secondary">Clear</a>
    </div>
</form>

{{-- Participants Table --}}
<div class="card shadow-sm">
    <div class="card-body">
        @if($registrations->isEmpty())
            <p class="text-center text-muted my-4">No participants found.</p>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Category</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>T-Shirt</th>
                        <th>Emergency Contact</th>
                        <th>Date Registered</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registrations as $index => $reg)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $reg->full_name }}</td>
                        <td>{{ $reg->age }}</td>
                        <td>{{ $reg->gender }}</td>
                        <td><span class="badge bg-danger">{{ $reg->marathon_category }}</span></td>
                        <td>{{ $reg->phone }}</td>
                        <td>{{ $reg->email }}</td>
                        <td>{{ $reg->tshirt_size }}</td>
                        <td>{{ $reg->emergency_contact_phone }}</td>
                        <td>{{ $reg->registration_date->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-muted mt-2">Total Participants: {{ $registrations->count() }}</p>
        @endif
    </div>
</div>
@endsection