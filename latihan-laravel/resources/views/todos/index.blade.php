<!DOCTYPE html>
<html>
<head>
    <title>ToDo List</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .card { padding: 12px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 8px; }
    </style>
</head>
<body>

<h1>ToDo List</h1>
<a href="{{ route('todos.create') }}">➕ Buat ToDo Baru</a>

@foreach($todos as $todo)
<div class="card">
    <h3>{{ $todo->title }}</h3>
    <p>{{ $todo->description }}</p>

    <form method="POST" action="{{ route('todos.destroy', $todo->id) }}">
        @csrf
        @method('DELETE')

        <button type="submit" onclick="return confirm('Apakah yakin ingin menandai sebagai selesai? Item akan dihapus.')">
            ✔ Tandai Selesai
        </button>
    </form>
</div>
@endforeach

</body>
</html>
