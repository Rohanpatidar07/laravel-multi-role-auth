<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow p-4">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="text-success"> Users Dashboard</h2>
                    <h3>Welcome, <span class="text-primary">{{ Auth::user()->name }}</span></h3>
<hr>
                    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <p><strong>Mobile:</strong> {{ Auth::user()->mobile }}</p>
                    <p><strong>Gender:</strong> {{ Auth::user()->gender }}</p>
                    <p><strong>Skills:</strong> {{ implode(', ', json_decode(Auth::user()->skills)) }}</p>
                </div>
                <div class="col-md-6">
                    @if(Auth::user()->image)
                        
                        <img src="{{ asset('images/'.Auth::user()->image) }}" 
                             alt="Profile Image" width="150" height="200" class="rounded">
                    @endif
 
                    <form action="{{ route('logout') }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-warning text-white fw-bold">Logout</button>
                    </form>

                    <a href="{{ route('user.edit', Auth::user()->id) }}" class="btn btn-primary fw-bold mt-2">Edit Profile</a>
                    <a href="{{ route('password.change') }}" class="btn btn-info fw-bold mt-2">Change Password</a>

                    <form action="{{ route('user.destroy', Auth::user()->id) }}" method="POST" class="mt-2"
                        onsubmit="return confirm('Are you sure you want to delete your account?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger fw-bold">Delete Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
