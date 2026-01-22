<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Изменения отчета | Outlaw</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1 class="create-title">Изменения отчета</h1>
    <form class="create-form" action="{{ route('reports.update', $report->id) }}" method="post">
        @csrf
        @method('PUT')
        <input type="text" name="number" value="{{ $report->number }}">
        <textarea name="description">{{ $report->description }}</textarea>
        <button type="submit">Изменить</button>
    </form>
</body>
</html>