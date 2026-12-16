<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 760px; margin: 40px auto; padding: 0 16px; color: #1a1a1a; }
        nav { display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
        nav a { color: #2563eb; text-decoration: none; }
        nav a.active { font-weight: 600; text-decoration: underline; }
        h1 { font-size: 22px; }
        h2 { font-size: 17px; margin-top: 32px; }
        a { color: #2563eb; }
        form.add { display: flex; gap: 8px; margin: 16px 0; flex-wrap: wrap; }
        input[type=text], input[type=email], input[type=number], input[type=date], select { padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; }
        input[type=text] { flex: 1; min-width: 0; }
        button { padding: 8px 14px; border: 0; border-radius: 6px; background: #2563eb; color: #fff; cursor: pointer; font-size: 14px; }
        button.small { padding: 4px 10px; font-size: 13px; background: #eee; color: #1a1a1a; }
        button.danger { background: #fee2e2; color: #b91c1c; }
        ul { list-style: none; padding: 0; }
        li { display: flex; align-items: center; gap: 8px; padding: 10px 0; border-bottom: 1px solid #eee; }
        li .text { flex: 1; }
        li form { margin: 0; }
        .done { text-decoration: line-through; color: #999; }
        .muted { color: #777; }
        .error { color: #b91c1c; font-size: 14px; margin: 4px 0; }
        /* tabulky pro knihy a vypujcky */
        table { width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 15px; }
        th, td { text-align: left; padding: 8px 6px; border-bottom: 1px solid #eee; }
        th { font-size: 13px; color: #777; font-weight: 600; }
        /* formular na vice radku (pridani knihy / vypujcky) */
        form.stack { display: grid; gap: 10px; margin: 16px 0; max-width: 360px; }
        form.stack label { font-size: 14px; display: grid; gap: 4px; }
        .badge { font-size: 12px; padding: 2px 8px; border-radius: 10px; background: #eee; }
        .badge.overdue { background: #fee2e2; color: #b91c1c; }
        .badge.returned { background: #dcfce7; color: #166534; }
        /* barevne odliseni stavu zarizeni (nazvy trid vraci Equipment::statusClass()) */
        .badge.status-active { background: #dcfce7; color: #166534; }   /* zelena - v provozu */
        .badge.status-service { background: #fef3c7; color: #92400e; }  /* oranzova - v servisu */
        .badge.status-retired { background: #e5e7eb; color: #4b5563; }  /* seda - vyrazeno */
        /* barevne odliseni stavu prihlasky (nazvy trid vraci Enrollment::statusClass()) */
        .badge.status-enrolled { background: #dbeafe; color: #1d4ed8; }  /* modra - aktivne prihlasen */
        .badge.status-cancelled { background: #fee2e2; color: #b91c1c; } /* cervena - zruseno */
        .badge.status-completed { background: #dcfce7; color: #166534; } /* zelena - dokonceno */
        .filters { display: flex; gap: 8px; margin: 16px 0; flex-wrap: wrap; align-items: center; }
        .filters a { font-size: 14px; padding: 4px 10px; border-radius: 10px; background: #f3f4f6; text-decoration: none; }
        .filters a.on { background: #2563eb; color: #fff; }
        .total { font-size: 17px; font-weight: 600; }
        td.num, th.num { text-align: right; }
        .event-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 16px; }
        .event-card { border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; min-width: 0; }
        .event-card h2 { margin: 8px 0; }
        .event-card__date { color: #555; font-size: 14px; }
        .table-scroll { overflow-x: auto; }
        .success { color: #166534; background: #dcfce7; padding: 10px; border-radius: 6px; }
        input[type=month], input[type=datetime-local] { padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font: inherit; max-width: 100%; }
        @media (max-width: 520px) { body { margin: 20px auto; } .filters { align-items: stretch; } .filters label { display: grid; gap: 4px; } table { font-size: 13px; } th, td { padding: 7px 4px; } }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}">Knihy</a>
        <a href="{{ route('readers.index') }}" class="{{ request()->routeIs('readers.*') ? 'active' : '' }}">Čtenáři</a>
        <a href="{{ route('loans.index') }}" class="{{ request()->routeIs('loans.*') ? 'active' : '' }}">Výpůjčky</a>
        <a href="{{ route('equipment.index') }}" class="{{ request()->routeIs('equipment.*') || request()->routeIs('service-records.*') ? 'active' : '' }}">Technika</a>
        <a href="{{ route('tasks.index') }}" class="{{ request()->routeIs('tasks.*') ? 'active' : '' }}">Úkoly</a>
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">Studenti</a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Kurzy</a>
        <a href="{{ route('events.public.index') }}" class="{{ request()->routeIs('events.public.*') ? 'active' : '' }}">Akce</a>
        <a href="{{ route('participants.index') }}" class="{{ request()->routeIs('participants.*') ? 'active' : '' }}">Účastníci</a>
    </nav>

    @yield('content')
</body>
</html>
