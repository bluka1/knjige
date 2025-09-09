<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
</head>
<body>
  @auth
   <form action="{{route('books.store')}}" method="POST" style="border: 1px solid black; max-width:400px; margin: auto; padding:20px">
    @csrf
    <div>
      <label>Author: <br>
        <input type="text" name="author" id="author" value="{{ old('author') }}">
      </label>
      @error('author')
        <p style='color: red'>{{$message}}</p>
      @enderror
    </div>

    <div>
      <label>Title: <br>
        <input type="text" name="title" id="title" value="{{ old('title') }}">
      </label>
      @error('title')
        <p style='color: red'>{{$message}}</p>
      @enderror
    </div>

    <div>
      <label>Year: <br>
        <input type="number" name="year" id="year" min='0' value="{{ old('year') }}">
      </label>
      @error('year')
        <p style='color: red'>{{$message}}</p>
      @enderror
    </div>

    <button type="submit">Create</button>
  </form>
  @else
  <p>Molimo prijavite se.</p>
  <a href="{{ url('prijava') }}" style="color: blue">Prijava -></a>
  @endauth
</body>
</html>