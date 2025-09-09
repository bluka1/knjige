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
  <h1>Dobrodošli, {{$user}}</h1>
  <br><br>
  <nav>
    <ul>
      <li><a href="/books" style="color:blue">Knjige</a></li>
    </ul>
  </nav>
  @else
  <h1>Prijava</h1>

  <br><br>

  <form action="{{ url('/obrada') }}" method="POST" style="border: 1px solid black; max-width:400px; margin: auto">
    @csrf
    <div>
      <label>Email: <br>
        <input type="email" name="email" id="email" value="{{ old('email') }}">
      </label>
      @error('email')
        <p style='color: red'>{{$message}}</p>
      @enderror
    </div>

    <div>
      <label>Lozinka: <br>
        <input type="password" name="password" id="password" value="{{ old('password') }}">
      </label>
      @error('password')
        <p style='color: red'>{{$message}}</p>
      @enderror
    </div>

    <button type="submit">Prijava</button>
  </form>
  @endauth
</body>
</html>