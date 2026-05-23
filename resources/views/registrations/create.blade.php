@extends('registrations.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">🏃 Milo Marathon Registration</h4>
            </div>
            <div class="card-body p-4">

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf

                    {{-- Personal Information --}}
                    <h5 class="fw-bold mb-3 text-danger">Personal Information</h5>

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                            value="{{ old('full_name') }}">
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Age</label>
                            <input type="number" name="age" class="form-control @error('age') is-invalid @enderror"
                                value="{{ old('age') }}">
                            @error('age')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                <option value="">-- Select Gender --</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Prefer not to say" {{ old('gender') == 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                            rows="2">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Race Information --}}
                    <h5 class="fw-bold mb-3 mt-4 text-danger">Race Information</h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Marathon Category</label>
                            <select name="marathon_category" class="form-select @error('marathon_category') is-invalid @enderror">
                                <option value="">-- Select Category --</option>
                                <option value="3K" {{ old('marathon_category') == '3K' ? 'selected' : '' }}>3K</option>
                                <option value="5K" {{ old('marathon_category') == '5K' ? 'selected' : '' }}>5K</option>
                                <option value="10K" {{ old('marathon_category') == '10K' ? 'selected' : '' }}>10K</option>
                                <option value="21K" {{ old('marathon_category') == '21K' ? 'selected' : '' }}>21K</option>
                            </select>
                            @error('marathon_category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Registration Date</label>
                            <input type="date" name="registration_date" class="form-control @error('registration_date') is-invalid @enderror"
                                value="{{ old('registration_date') }}">
                            @error('registration_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">T-Shirt Size</label>
                        <select name="tshirt_size" class="form-select @error('tshirt_size') is-invalid @enderror">
                            <option value="">-- Select Size --</option>
                            @foreach(['XS','S','M','L','XL','XXL'] as $size)
                                <option value="{{ $size }}" {{ old('tshirt_size') == $size ? 'selected' : '' }}>{{ $size }}</option>
                            @endforeach
                        </select>
                        @error('tshirt_size')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Emergency Contact --}}
                    <h5 class="fw-bold mb-3 mt-4 text-danger">Emergency Contact</h5>

                    <div class="mb-3">
                        <label class="form-label">Emergency Contact Phone</label>
                        <input type="text" name="emergency_contact_phone" class="form-control @error('emergency_contact_phone') is-invalid @enderror"
                            value="{{ old('emergency_contact_phone') }}">
                        @error('emergency_contact_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-danger btn-lg">Submit Registration</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection