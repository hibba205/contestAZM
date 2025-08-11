@extends('partials.admin.main')
@section('content')
    <div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-2 d-none d-md-block sidebar">
      <div class="text-center mb-4">
      <div class="logo">
                        <a href="index.html"><img src="{{ asset('user/assets/img/logo/logo.png') }}" alt=""></a>
                    </div>
      </div>
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link active" href="{{ url('/admin/user') }}"><i class="bi bi-speedometer2 me-2"></i>User</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('/admin/feedback') }}"><i class="bi bi-film me-2"></i>Feedback</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('/admin/products') }}"><i class="bi bi-building me-2"></i>Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="{{ url('/admin/gallery') }}"><i class="bi bi-people me-2"></i>Gallery</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="bi bi-box-arrow-right me-2"></i>Logout
          </a>
        </li>
          <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
           @csrf
          </form>
      </ul>
    </nav>

    <!-- Main -->
    <main class="col-md-10 ms-sm-auto px-md-4">
      <h2 class="mt-4">Registered Users</h2>

      <div class="card mt-4 p-3">
        <div class="d-flex justify-content-between mb-3">
          <h5>User List</h5>
        </div>
        <table class="table table-dark table-hover mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Age</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($users as $user)
            <tr>
              <td>{{ $user->id }}</td>
              <td>{{ $user->name }}</td>
              <td>{{ $user->email }}</td>
              <td>{{ $user->role }}</td>
              <td>{{ $user->age }}</td>
            </tr>
              
            @endforeach


          </tbody>
        </table>
      </div>

    </main>
  </div>
</div>
@endsection
