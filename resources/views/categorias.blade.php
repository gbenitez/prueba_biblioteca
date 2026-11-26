@extends('base')
@section('titulo', 'Categorías')
@section('descripcion', 'Lista de categorías')
@section('clase-body', 'bg-white text-zinc-900')
@section('cuerpo')

<main id="contenido" class="mx-auto max-w-6xl px-4 py-10">
  <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <h1 class="text-3xl font-semibold tracking-tight">Categorías</h1>
    <a href="{{ route('books.index') }}" class="text-sm font-semibold underline">Libros</a>
  </header>

  @if ($errors->any())
    <ul class="mb-6 list-disc ps-5 text-sm text-red-700">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="{{ route('categories.store') }}" data-solo-boton class="mb-10 grid max-w-xl gap-3">
    @csrf
    <label for="name">Nombre</label>
    <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="255" class="rounded-lg border border-zinc-300 px-3 py-2">
    <button type="submit" class="w-fit rounded-full bg-zinc-900 px-5 py-2 font-semibold text-white">Agregar categoría</button>
  </form>

  <div class="overflow-x-auto rounded-xl border border-zinc-200">
    <table class="min-w-full text-left text-sm">
      <thead class="bg-zinc-50 text-xs font-semibold tracking-wide text-zinc-500 uppercase">
        <tr>
          <th scope="col" class="px-4 py-3">Nombre</th>
          <th scope="col" class="px-4 py-3">Acciones</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-200">
        @forelse ($categories as $category)
          <tr>
            <th scope="row" class="px-4 py-3 font-medium">{{ $category->name }}</th>
            <td class="px-4 py-3">
              <form method="POST" action="{{ route('categories.destroy', $category->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="font-semibold text-red-700">Eliminar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="2" class="px-4 py-10 text-center text-zinc-500">No hay categorías para mostrar.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</main>
@endsection
