<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homework System - @yield('title')</title>
    <!-- Modern Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="fade-in">
    @auth
    <div class="app-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Homework System</h2>
            
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">Manage Students</a>
                <a href="{{ route('admin.teachers.index') }}" class="nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">Manage Teachers</a>
                <a href="{{ route('admin.years.index') }}" class="nav-link {{ request()->routeIs('admin.years.*') ? 'active' : '' }}">Manage Years</a>
            @elseif(auth()->user()->role === 'teacher')
                <a href="{{ route('teacher.dashboard') }}" class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('teacher.homework.create') }}" class="nav-link {{ request()->routeIs('teacher.homework.create') ? 'active' : '' }}">Create Homework</a>
            @else
                <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('student.grades') }}" class="nav-link {{ request()->routeIs('student.grades') ? 'active' : '' }}">My Grades</a>
            @endif
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="topbar">
                <div>
                    <h3>@yield('title')</h3>
                </div>
                <div class="topbar-right">
                    <span>
                        {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                        @if(auth()->user()->role === 'student')
                            | Year: {{ auth()->user()->academicYear->name ?? 'N/A' }}
                            | Section: {{ auth()->user()->section->name ?? 'N/A' }}
                            | Roll No: {{ auth()->user()->roll_number ?? 'N/A' }}
                        @endif
                    </span>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
    @else
        @yield('content')
    @endauth
</body>
</html>
