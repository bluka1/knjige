<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
</head>
<body>
  <h1>Books</h1>
  <br><br>
  <ul>
    @forelse ($books as $book)
      <li>{{$book->author}} - {{$book->title}} - {{$book->year}} 
        <form action="{{ route('books.destroy', $book->id) }}" method="POST">
          @csrf
          @method('DELETE')
          <button type="submit">X</button>
        </form>
        <a href="{{ route('books.show', $book->id) }}" style="color:blue">Detalji -></a>
      </li>
    @empty
      <p>U bazi ne postoje knjige</p>
    @endforelse
  </ul>

  <br><br>
  <a href="{{ url('/books/create') }}" style="color:blue">Dodaj novu knjigu -></a>
</body>
</html>