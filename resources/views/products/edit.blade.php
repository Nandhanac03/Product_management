@extends('layout.admin')
@section('content')

<style>
.edit-inline-container {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.edit-input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
}

.btn-update {
    background: #2196F3;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.btn-update:hover {
    background: #0b7dda;
}

</style>



<tbody>

    <!-- HIDDEN EDIT ROW -->
    <tr id="edit-row-{{ $product->id }}" style="display: none;">
        <td colspan="6">
            <form action="{{ url('/products/'.$product->id) }}" method="POST" class="edit-inline-form">
                @csrf
                @method('PUT')

                <div class="edit-inline-container">

                    <input type="text" name="name" value="{{ $product->name }}" class="edit-input">

                    <textarea name="description" class="edit-input">{{ $product->description }}</textarea>

                    <input type="number" name="price" value="{{ $product->price }}" class="edit-input">

                    <input type="number" name="stock_quantity" value="{{ $product->stock_quantity }}" class="edit-input">

                    <button type="submit" class="btn-update">Update</button>
                </div>
            </form>
        </td>
    </tr>

</tbody>
<script>
function toggleEdit(id) {
    let row = document.getElementById('edit-row-' + id);
    row.style.display = (row.style.display === 'none') ? '' : 'none';
}
</script>

@endsection
