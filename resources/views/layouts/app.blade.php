<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f0ff; }
        nav { background: #5b21b6; padding: 14px 24px; display: flex; gap: 20px; flex-wrap: wrap; }
        nav a { color: #fff; text-decoration: none; font-size: 14px; padding: 6px 12px; border-radius: 4px; }
        nav a:hover, nav a.active { background: #7c3aed; }
        .container { max-width: 960px; margin: 30px auto; padding: 0 20px; }
        h1 { color: #5b21b6; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(91,33,182,0.10); }
        th { background: #5b21b6; color: #fff; padding: 12px 16px; text-align: left; font-size: 14px; }
        td { padding: 11px 16px; border-bottom: 1px solid #ede9fe; font-size: 14px; color: #333; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f5f0ff; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('colleges') }}" class="{{ request()->routeIs('colleges') ? 'active' : '' }}">Colleges</a>
        <a href="{{ route('programs') }}" class="{{ request()->routeIs('programs') ? 'active' : '' }}">Programs</a>
        <a href="{{ route('levels') }}" class="{{ request()->routeIs('levels') ? 'active' : '' }}">Levels</a>
        <a href="{{ route('advisers') }}" class="{{ request()->routeIs('advisers') ? 'active' : '' }}">Advisers</a>
        <a href="{{ route('students') }}" class="{{ request()->routeIs('students') ? 'active' : '' }}">Students</a>
        <a href="{{ route('student-records') }}" class="{{ request()->routeIs('student-records') ? 'active' : '' }}">Student Records</a>
    </nav>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>