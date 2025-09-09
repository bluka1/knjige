<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
</head>
<body>
  <h1>Uredi detalje o knjizi</h1>
  <form action="{{ route('books.update', $book->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label for="author">Autor:</label>
    <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}"><br><br>

    <label for="title">Naslov:</label>
    <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}"><br><br>

    <label for="year">Godina izdanja:</label>
    <input type="number" id="year" name="year" value="{{ old('year', $book->year) }}"><br><br>

    <button type="submit">Spremi promjene</button>
  </form>
  <a href="{{ url('/books') }}" style="color:blue">Natrag na popis knjiga -></a>
</body>
</html>