<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    {{-- @extends('layouts.app')

@section('content') --}}
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header">
                    <h4>Edit Profile</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="text" name="mobile" value="{{ $user->mobile }}" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Gender</label>
                            <input type="radio" name="gender" value="Male" {{ $user->gender=='Male' ? 'checked' : '' }}> Male
                            <input type="radio" name="gender" value="Female" {{ $user->gender=='Female' ? 'checked' : '' }}> Female
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ $user->email }}" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Skills</label><br>
                            @php $skills = ['PHP', 'Laravel', 'JavaScript']; @endphp
                            @foreach($skills as $skill)
                                <input type="checkbox" name="skills[]" value="{{ $skill }}" 
                                    {{ in_array($skill, json_decode($user->skills)) ? 'checked' : '' }}>
                                {{ $skill }}
                            @endforeach
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Profile Image</label><br>
                            @if($user->image)
                                <img src="{{ asset('images/'.$user->image) }}" width="100" class="mb-2">
                            @endif
                            <input type="file" name="image" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-success w-100">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- @endsection --}}

</body>
</html>