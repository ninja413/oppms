@extends('manager.layout')

@section('content')
<div class="container d-flex justify-content-center">
    <div class="card w-75 mt-5">
        <div class="card-body">
            <a href="{{ route('problem.manager.show', ['plantation' => $plantation->id]) }}" class="btn btn-secondary btn-sm mb-3">Back to Problems</a>


            <!-- Edit Category Modal -->
            <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editCategoryForm" action="" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="editCategoryName" class="form-label">Category Name</label>
                                    <input type="text" class="form-control" id="editCategoryName" name="name" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Confirm</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>



            <h2 class="card-title text-center mb-4">Manage Categories for {{ $plantation->plantation_name }}</h2>

            <div class="my-4">
                <h3>Add New Category</h3>
                <form action="{{ route('categories.manager.store', $plantation->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>

            <div class="my-4">
                <h3>Existing Categories</h3>
                <ul class="list-group">
                    @foreach ($plantation->problemCategories as $category)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $category->name }}
                            <div>
                                <a href="javascript:void(0);" class="btn btn-sm btn-primary edit-category" data-id="{{ $category->id }}" data-name="{{ $category->name }}" data-plantationId="{{ $plantation->id }}">Edit</a>
                                <button class="btn btn-sm btn-danger" form="delete-category-{{ $category->id }}">Delete</button>
                                <form action="{{ route('categories.manager.destroy', ['plantation' => $plantation->id, 'category' => $category->id]) }}" method="POST" style="display: none;" id="delete-category-{{ $category->id }}">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    // Confirm deletion
    document.querySelectorAll('.btn-danger').forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            const formId = this.getAttribute('form');
            if (confirm('Are you sure?')) {
                document.getElementById(formId).submit();
            }
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
    const editButtons = document.querySelectorAll('.edit-category');
    editButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            const categoryId = e.target.getAttribute('data-id');
            const categoryName = e.target.getAttribute('data-name');
            const plantationId = "{{ $plantation->id }}"; // Directly using the Plantation ID from the Blade template
            const editForm = document.getElementById('editCategoryForm');
            document.getElementById('editCategoryName').value = categoryName;
            editForm.action = `/manager/plantations/${plantationId}/categories/${categoryId}/update`; // Make sure this URL matches your routes
            new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
        });
    });
});
</script>

@endsection
