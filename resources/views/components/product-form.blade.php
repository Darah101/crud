@props([
    'action',
    'method' => 'POST',
    'product' => null,
    'submitLabel' => 'Save',
])

<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <div>
        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name', $product?->name) }}">
    </div>
    <div>
        <label>Description:</label>
        <textarea name="description">{{ old('description', $product?->description) }}</textarea>
    </div>
    <div>
        <label>Price:</label>
        <input type="text" name="price" value="{{ old('price', $product?->price) }}">
    </div>
    <button type="submit">{{ $submitLabel }}</button>
</form>
