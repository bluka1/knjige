1. dodamo link u `index.blade.php`
```html
<a href="{{ route('books.show', $book->id) }}" style="color:blue">Detalji -></a>
```

2. dodamo view `show.blade.php`
```php
<body>
  <h1>{{ $book->title }}</h1>
  <p>Autor: {{ $book->author }}</p>
  <p>Godina: {{ $book->year }}</p>
  <br><br>
  <a href="{{ route('books.edit', $book->id) }}" style="color:blue">Uredi knjigu</a>
  <br><br>
  <a href="{{ route('books.index') }}" style="color:blue">Nazad na spisak knjiga</a>
</body>
```

3. u `BookController.php` popunimo edit, show i update metode
```php
  public function show(string $id)
  {
      $book = Book::find($id);
      return view('books.show', compact('book'));
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $id)
  {
      $book = Book::find($id);
      return view('books.edit', compact('book'));
  }

  /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
          'title' => 'required',
          'author' => 'required',
          'year' => 'required'
        ],[
          'title.required' => 'Molimo unesite naslov',
          'author.required' => 'Molimo unesite autora',
          'year.required' => 'Molimo unesite godinu',
        ]);

        $book = Book::find($id);
        $book->update([
          'author' => $validatedData['author'],
          'title' => $validatedData['title'],
          'year' => $validatedData['year'],
          'user_id' => Auth::user()->id
        ]);

        return redirect()->route('books.index');
    }
```