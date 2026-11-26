@extends('base')
@section('titulo', 'Lista de libros')
@section('descripcion', 'Lista de libros')
@section('clase-body', 'bg-white text-zinc-900')
@section('cuerpo')

<main id="contenido" class="mx-auto max-w-6xl px-4 py-10">
  <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <h1 class="text-3xl font-semibold tracking-tight">Lista de libros</h1>
    <a href="{{ route('categories.index') }}" class="text-sm font-semibold underline">Categorías</a>
  </header>

  @if ($errors->any())
    <ul class="mb-6 list-disc ps-5 text-sm text-red-700">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form id="form-libro" method="POST" action="{{ $editing ? route('books.update', $editing) : route('books.store') }}" data-solo-boton class="mb-10 grid max-w-xl gap-3">
    @csrf
    @if ($editing)
      @method('PUT')
    @endif
    <label for="title">Título</label>
    <input id="title" name="title" type="text" value="{{ old('title', $editing->title ?? '') }}" required maxlength="255" class="rounded-lg border border-zinc-300 px-3 py-2">

    <label for="author">Autor</label>
    <input id="author" name="author" type="text" value="{{ old('author', $editing->author ?? '') }}" required maxlength="255" class="rounded-lg border border-zinc-300 px-3 py-2">

    <label for="description">Descripción</label>
    <textarea id="description" name="description" maxlength="255" class="rounded-lg border border-zinc-300 px-3 py-2">{{ old('description', $editing->description ?? '') }}</textarea>

    <label for="published_year">Año</label>
    <input id="published_year"  name="published_year" type="number" value="{{ old('published_year', $editing->published_year ?? '') }}" required maxlength="255" class="rounded-lg border border-zinc-300 px-3 py-2">

    <label for="category_id">Categoría</label>
    <select id="category_id" name="category_id" required class="rounded-lg border border-zinc-300 px-3 py-2">
      <option value="">Selecciona una categoría</option>
      @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected(old('category_id', $editing->category_id ?? null) == $category->id)>{{ $category->name }}</option>
      @endforeach
    </select>

    <div class="flex items-center gap-4">
      <button type="submit" class="w-fit rounded-full bg-zinc-900 px-5 py-2 font-semibold text-white">{{ $editing ? 'Guardar cambios' : 'Agregar libro' }}</button>
      @if ($editing)
        <a href="{{ route('books.index', request()->only('category')) }}" class="text-sm font-semibold underline">Cancelar</a>
      @endif
    </div>
  </form>

  <form method="GET" action="{{ route('books.index') }}" class="mb-6 flex flex-wrap items-end gap-3">
    <div class="grid gap-2">
      <label for="filtro-categoria">Filtrar por categoría</label>
      <select id="filtro-categoria" name="category" class="rounded-lg border border-zinc-300 px-3 py-2">
        <option value="">Todas</option>
        @foreach ($categories as $category)
          <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="w-fit rounded-full bg-zinc-900 px-5 py-2 font-semibold text-white">Filtrar</button>
  </form>

  <div class="overflow-x-auto rounded-xl border border-zinc-200">
    <table class="min-w-full text-left text-sm">
      <thead class="bg-zinc-50 text-xs font-semibold tracking-wide text-zinc-500 uppercase">
        <tr>
          <th scope="col" class="px-4 py-3">Título</th>
          <th scope="col" class="px-4 py-3">Autor</th>
          <th scope="col" class="px-4 py-3">Descripción</th>
          <th scope="col" class="px-4 py-3">Año</th>
          <th scope="col" class="px-4 py-3">Categoría</th>
          <th scope="col" class="px-4 py-3">Acciones</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-200">
        @forelse ($books as $book)
          <tr>
            <th scope="row" class="px-4 py-3 font-medium">{{ $book->title }}</th>
            <td class="px-4 py-3">{{ $book->author }}</td>
            <td class="px-4 py-3">{{ $book->description }}</td>
            <td class="px-4 py-3">{{ $book->published_year }}</td>
            <td class="px-4 py-3">{{ $book->category->name ?? 'Sin categoría' }}</td>
            <td class="px-4 py-3">
              <div class="flex items-center gap-3">
                <a href="{{ route('books.index', array_filter(['editar' => $book->id, 'category' => request('category')])) }}" class="font-semibold underline">Editar</a>
                <form method="POST" action="{{ route('books.destroy', $book->id) }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="font-semibold text-red-700">Eliminar</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-4 py-10 text-center text-zinc-500">No hay libros para mostrar.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</main>
@endsection
