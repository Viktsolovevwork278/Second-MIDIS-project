<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Создать отчет | Outlaw</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1 class="create-title">Создать отчет</h1>
    <form action="{{ route('reports.store') }}" class="create-form" method="post">
        @csrf
        <input type="text" name="number" placeholder="Номер машины">
        <textarea name="description" placeholder="Описание машины"></textarea>
        <button type="submit">Создать</button>
    </form>
</body>
</html>