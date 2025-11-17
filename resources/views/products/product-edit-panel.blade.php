<tbody>
@foreach ($products as $product)
    <tr>
        <td>{{ $product->id }}</td>

        <!-- CLICK NAME TO SHOW EDIT FORM -->
        <td>
            <a href="#" onclick="toggleEdit({{ $product->id }})">
                {{ $product->name }}
            </a>
        </td>

        <td>{{ $product->description }}</td>
        <td>{{ $product->price }}</td>
        <td>{{ $product->stock_quantity }}</td>

        <td class="actions">
            <button type="button" class="btn-delete" onclick="confirmDelete({{ $product->id }})">Delete</button>

            <form id="delete-form-{{ $product->id }}" action="{{ url('/products/'.$product->id) }}" method="POST" style="display:none;">
                @csrf
                @method('DELETE')
            </form>
        </td>
    </tr>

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
@endforeach
</tbody>
<script>
function toggleEdit(id) {
    let row = document.getElementById('edit-row-' + id);
    row.style.display = (row.style.display === 'none') ? '' : 'none';
}
</script>
