<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Отчеты | Outlaw</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <h1 class="reports-title">Отчеты</h1>
        <div class="reports-filter">
            <p>Сортировка по дате создания:</p>
            <a href="{{ route('reports.index', ['sort' => 'desc', 'status' => $status]) }}">Сначала новые ↑</a>
            <a href="{{ route('reports.index', ['sort' => 'asc', 'status' => $status]) }}">Сначала старые ↓</a>
        </div>
        <div class="reports-filter">
            <p>Фильтрация по статусу:</p>
            <ul>
            @foreach ($statuses as $status)
                <li>
                    <a href="{{ route('reports.index', ['sort' => $sort, 'status' => $status->id]) }}">{{ $status->name }}</a>
                </li>
            @endforeach
            </ul>
        </div>
        <div class="reports-list">
            @foreach ($reports as $report)
            <div class="report">
                <p class="reports-number">Номер авто - {{ $report->number }}</p>
                <p class="reports-description"> Описание авто - {{ $report->description }}</p>
                <p class="reports-created-at">Заявление создано: {{ $report->created_at }}</p>
                @if ($report->status->name == 'Новое') 
                    <p class="reports-status reports-status-new">Статус заявления: {{ $report->status->name }}</p>
                 @elseif ($report->status->name == 'Подтверждено') 
                    <p class="reports-status reports-status-agree">Статус заявления: {{ $report->status->name }}</p>
                 @elseif ($report->status->name == 'Отклонено') 
                    <p class="reports-status reports-status-not-agree">Статус заявления: {{ $report->status->name }}</p>
                
                @endif
                <div class="reports-control">
                    <form action="{{ route('reports.destroy', $report->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="reports-delete-button" type="submit">Удалить</button>
                    </form>
                    <a class="reports-link" href="{{ route('reports.show', $report->id) }}">Изменить</a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="reports-pagination">
            {{ $reports->links() }}
        </div>
        <a class="reports-create-button" href="{{ route('reports.create') }}">+</a>

    </div>
</body>
</html>